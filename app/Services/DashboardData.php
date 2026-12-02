<?php

namespace App\Services;

use DateTimeImmutable;
use Illuminate\Support\Facades\DB;

class DashboardData
{
    public static function scope($stores, $activeId, $requested, bool $canViewCompany): array
    {
        if ($requested !== null) {
            abort_unless(is_string($requested) && ctype_digit($requested) && (int) $requested > 0, 404);
            $store = $stores->firstWhere('id', (int) $requested);
            abort_unless($store, 403);
            return [false, $store, collect([$store])];
        }
        if ($canViewCompany) return [true, null, $stores];

        $store = $stores->firstWhere('id', $activeId) ?? $stores->first();
        abort_unless($store, 403, 'No active location is assigned to your account.');
        return [false, $store, collect([$store])];
    }

    public static function week(?string $date): array
    {
        $day = $date === null ? new DateTimeImmutable('today') : DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        abort_unless($day && ($date === null || $day->format('Y-m-d') === $date), 422, 'Select a valid reporting date.');
        $start = $day->modify('-' . (((int) $day->format('w') + 1) % 7) . ' days');
        return [$start, $start->modify('+6 days')];
    }

    public function weeklyLabor(array $locationIds, string $start, string $end): array
    {
        $headers = DB::table('laborheadersections')->whereIn('location_id', $locationIds)
            ->where('start_date', '<=', $start)->where('end_date', '>=', $end)
            ->orderByDesc('start_date')->orderByDesc('id')->get()->unique('location_id');
        if ($headers->isEmpty()) return [];

        $rows = DB::table('laboursections as l')->join('payroll_employees as e', 'e.id', '=', 'l.empId')
            ->leftJoin('payroll_categories as c', 'c.id', '=', 'l.catId')
            ->whereIn('l.header_id', $headers->pluck('id'))
            ->get(['l.header_id', 'l.weekNo', 'l.depId', 'l.empId', 'l.rate', 'e.rateperhour', 'e.salary', 'c.name as category'])
            ->groupBy('header_id');
        $costByStore = [];
        foreach ($headers as $header) {
            $entries = $rows->get($header->id, collect());
            if ($entries->isEmpty()) continue;
            $cost = 0;
            $offset = (int) ((new DateTimeImmutable($header->start_date))->diff(new DateTimeImmutable($start))->days / 7);
            $week = (int) $header->start_week + $offset;
            $weekEntries = $entries->where('weekNo', $week);
            foreach ($entries->unique(fn ($row) => $row->depId . ':' . $row->empId) as $employee) {
                $cost += (float) $employee->salary;
            }
            foreach ($weekEntries as $entry) {
                $category = strtolower(trim((string) $entry->category));
                if ($category !== 'salary') {
                    $cost += (float) $entry->rate * (float) $entry->rateperhour * ($category === 'overtime' ? 1.5 : 1);
                }
            }
            if ($weekEntries->isNotEmpty() || $cost > 0) {
                $costByStore[$header->location_id] = round($cost, 2);
            }
        }
        return $costByStore;
    }
}
