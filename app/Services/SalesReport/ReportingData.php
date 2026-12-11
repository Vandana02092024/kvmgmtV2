<?php

namespace App\Services\SalesReport;

use DateTimeImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ReportingData
{
    private const GROUPS = [
        'sale' => ['sales', 'Sales', 'sale_sales'],
        'dis' => ['discounts', 'Discounts', 'dis_sales'],
        'adj' => ['adjustments', 'Adjustments', 'adj_sales'],
        'rec' => ['receipts', 'Receipts', 'rec_sales'],
    ];

    public function stores($userId)
    {
        return DB::table('locations')->where('status', '1')
            ->whereIn('id', DB::table('user_locations')->where('user', $userId)->select('location'))
            ->orderBy('location')->get(['id', 'location', 'location_code']);
    }

    public function categories()
    {
        $categories = [];
        foreach (self::GROUPS as $key => [$table]) {
            $categories[$key] = DB::table($table)->where('status', '1')->orderBy('name')->pluck('name', 'id');
        }
        return $categories;
    }

    public function summary($location, $start, $end)
    {
        $values = DB::table('salesections')->where('location_id', $location)->whereBetween('dataDate', [$start, $end])
            ->groupBy('nameDep')->selectRaw('nameDep, SUM(amount) AS total')->pluck('total', 'nameDep');
        $summary = [];
        foreach (self::GROUPS as $key => [, , $column]) $summary[$column] = number_format((float) ($values[$key] ?? 0), 2);
        return [(object) $summary];
    }

    public function build(array $input, $userId)
    {
        $rules = ['strDate' => ['required', 'date_format:m-d-Y'], 'endDate' => ['required', 'date_format:m-d-Y', 'after_or_equal:strDate'],
            'sortBy' => ['required', 'in:0,1,2,3'], 'sortBy1' => ['required', 'in:0,1,2']];
        foreach (['location', 'sale', 'dis', 'adj', 'rec'] as $key) {
            $rules[$key] = ['required', 'string', 'max:12000', 'regex:/\A\d+(?:,\d+)*\z/'];
        }
        $filters = Validator::make($input, $rules)->validate();
        $start = DateTimeImmutable::createFromFormat('!m-d-Y', $filters['strDate'])->format('Y-m-d');
        $end = DateTimeImmutable::createFromFormat('!m-d-Y', $filters['endDate'])->format('Y-m-d');
        $locationIds = array_unique(array_map('intval', explode(',', $filters['location'])));
        $stores = $this->stores($userId)->whereIn('id', $locationIds)->values();
        if (!$stores->count() || $stores->count() !== count($locationIds)) {
            throw ValidationException::withMessages(['location' => 'Select locations assigned to your account.']);
        }

        $mode = (int) $filters['sortBy1'];
        $catalog = $this->categories();
        $ids = $departments = $categoryTotals = $periods = $locationTotals = [];
        foreach (self::GROUPS as $key => [, $label]) {
            if ($mode === 2 && $key !== 'sale') {
                $departments[$label] = [];
                continue;
            }
            $ids[$key] = $catalog[$key]->only(explode(',', $filters[$key]))->keys()->all();
            $departments[$label] = $catalog[$key]->only($ids[$key])->all();
        }
        $emptyStores = array_fill_keys($stores->pluck('id')->all(), 0);
        $groups = array_filter($ids);
        $daily = !$groups ? [] : DB::table('salesections')->whereIn('location_id', $locationIds)
            ->whereBetween('dataDate', [$start, $end])
            ->where(function ($query) use ($mode) {
                if ($mode === 2) {
                    $query->whereRaw('LENGTH(TRIM(unit)) > 0');
                    return;
                }
                $query->whereRaw('LENGTH(TRIM(amount)) > 0');
                if ($mode === 0) {
                    $query->orWhere(fn ($sale) => $sale->where('nameDep', 'sale')->whereRaw('LENGTH(TRIM(unit)) > 0'));
                }
            })
            ->where(function ($query) use ($groups) {
                foreach ($groups as $group => $selected) {
                    $query->orWhere(fn ($field) => $field->where('nameDep', $group)->whereIn('nameId', $selected));
                }
            })->groupBy('dataDate', 'location_id', 'nameDep', 'nameId')
            ->selectRaw('dataDate, location_id, nameDep, nameId, SUM(amount) AS total_amount, SUM(unit) AS total_units')->get();

        foreach ($daily as $record) {
            $date = new DateTimeImmutable($record->dataDate);
            $period = match ((int) $filters['sortBy']) {
                1 => $date->modify('-' . (((int) $date->format('w') + 1) % 7) . ' days')->format('Y-m-d'),
                2 => $date->format('Y-m-01'),
                3 => $date->format('Y-01-01'),
                default => $date->format('Y-m-d'),
            };
            $store = $record->location_id;
            $group = $record->nameDep;
            $id = $record->nameId;
            $amount = (float) $record->total_amount;
            $units = (float) $record->total_units;
            $periods[$period][$store][$group][$id] ??= [0, 0];
            $periods[$period][$store][$group][$id][0] += $amount;
            $periods[$period][$store][$group][$id][1] += $units;
            $locationTotals[$group][$store][0] = ($locationTotals[$group][$store][0] ?? 0) + $amount;
            $locationTotals[$group][$store][1] = ($locationTotals[$group][$store][1] ?? 0) + $units;
            if ($group === 'sale') {
                $categoryTotals[$id][$store] = ($categoryTotals[$id][$store] ?? 0) + $units;
            }
        }

        $rows = $trend = $unitRows = $overview = $graphs = $trendGraphs = [];
        ksort($periods);
        foreach ($periods as $date => $period) {
            $label = match ((int) $filters['sortBy']) {
                2 => (new DateTimeImmutable($date))->format('M Y'),
                3 => substr($date, 0, 4),
                default => $date,
            };
            $row = ['sortBy' => $label, 'periodKey' => $date];
            $point = ['sortBy' => $label];
            foreach ($emptyStores as $store => $zero) {
                $field = 'location_' . $store;
                $sales = $period[$store]['sale'] ?? [];
                $amount = array_sum(array_column($sales, 0));
                $units = array_sum(array_column($sales, 1));
                $row[$field] = $this->display($amount, $units, $mode, true);
                $point[$field] = round($amount, 2);
                foreach (self::GROUPS as $group => [, $department]) {
                    foreach ($period[$store][$group] ?? [] as $id => [$amount, $units]) {
                        $row[$field . '_' . $department][$id] = $this->display($amount, $units, $mode, $group === 'sale');
                    }
                }
            }
            $rows[] = $row;
            $trend[] = $point;
        }

        foreach ($categoryTotals as $id => $values) {
            $point = ['name' => $catalog['sale'][$id]];
            foreach ($emptyStores as $store => $zero) $point['location_' . $store] = round($values[$store] ?? 0, 2);
            $unitRows[] = $point;
        }
        if ($locationTotals) {
            foreach (self::GROUPS as $group => [, $label]) {
                if (!isset($locationTotals[$group])) continue;
                $point = ['department' => $label];
                foreach ($emptyStores as $store => $zero) {
                    $totals = $locationTotals[$group][$store] ?? [0, 0];
                    $point['location_' . $store] = round($totals[$mode === 2 ? 1 : 0], 2);
                }
                $overview[] = $point;
            }
        }
        foreach ($stores as $store) {
            $graph = ['valueField' => 'location_' . $store->id, 'title' => $store->location];
            $graphs[] = $graph + ['type' => 'column', 'fillAlphas' => 0.8];
            $trendGraphs[] = $graph + ['bullet' => 'round', 'lineThickness' => 2];
        }

        return ['allLocations' => $stores, 'departmentArr' => array_keys($departments), 'reportRows' => array_reverse($rows),
            'charts' => ['overview' => ['graph_data' => $overview, 'graphs' => $graphs],
                'sales' => ['result' => $mode !== 2 && isset($locationTotals['sale']) ? $trend : [], 'graphline' => $trendGraphs],
                'units' => ['result' => $mode !== 1 ? $unitRows : [], 'graphUnit' => $trendGraphs]]] + $departments;
    }

    private function display($amount, $units, int $mode, bool $sale): string
    {
        $money = '$' . number_format($amount, 2);
        if (!$sale) return $mode === 2 ? '—' : $money;
        $quantity = rtrim(rtrim(number_format($units, 2, '.', ','), '0'), '.');
        return match ($mode) {
            0 => $money . ' / ' . $quantity . ' units',
            2 => $quantity,
            default => $money,
        };
    }
}
