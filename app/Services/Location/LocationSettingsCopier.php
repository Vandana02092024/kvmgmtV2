<?php

namespace App\Services\Location;

use App\Location;
use App\Menu;
use App\MenuLocation;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LocationSettingsCopier
{
    public function create(array $attributes, ?int $sourceId = null): Location
    {
        return DB::transaction(function () use ($attributes, $sourceId) {
            if ($sourceId !== null && !Location::whereKey($sourceId)->where('status', '1')->sharedLock()->first()) {
                throw ValidationException::withMessages([
                    'copy_settings_from' => 'Select an active location to copy settings from.',
                ]);
            }

            // These optional form fields have non-null columns in the existing schema.
            $attributes['rank'] = $attributes['rank'] ?? 0;
            $attributes['rate'] = $attributes['rate'] ?? 0;
            $attributes['entity_name'] = $attributes['entity_name'] ?? '';
            $location = Location::create($attributes);

            if ($sourceId === null) {
                foreach (Menu::where('status', '1')->get() as $menu) {
                    MenuLocation::create(['location_id' => $location->id, 'menu_id' => $menu->id, 'status' => '1']);
                }
            } else {
                $this->copyAssignments($sourceId, $location->id);
            }

            return $location;
        });
    }

    private function copyAssignments(int $sourceId, int $targetId): void
    {
        // Keep shared setting IDs. Never duplicate the master records, employees,
        // user permissions or operational data belonging to the source store.
        $assignments = [
            ['sale_locations', 'location', 'sales', ['sale' => 'id']],
            ['discount_locations', 'location', 'discounts', ['discount' => 'id']],
            ['adjustment_locations', 'location', 'adjustments', ['adjustment' => 'id']],
            ['receipt_locations', 'location', 'receipts', ['receipt' => 'id']],
            ['payroll_category_locations', 'location', 'payroll_categories', ['payrollcat_id' => 'id']],
            ['payroll_department_locations', 'location', 'payroll_departments', ['payrolldep_id' => 'id']],
            ['menu_locations', 'location_id', 'menus', ['menu_id' => 'id'], ['status']],
            ['seller_delivery_days', 'location_id', 'sellers', ['seller_id' => 'id'], ['delivery_day']],
        ];

        foreach ($assignments as $assignment) {
            [$table, $locationColumn, $master, $keys] = $assignment;
            $columns = array_merge(array_keys($keys), $assignment[4] ?? []);
            $query = DB::table($table . ' as assignment')->where('assignment.' . $locationColumn, $sourceId);
            foreach ($keys as $foreignKey => $primaryKey) {
                $query->join($master . ' as setting', 'setting.' . $primaryKey, '=', 'assignment.' . $foreignKey);
            }

            // Calendar/store weeks and temporary sales-row flags deliberately use
            // database defaults, exactly as when assigning a setting manually.
            $rows = $query->select(array_map(fn ($column) => 'assignment.' . $column, $columns))->distinct()->get();
            $timestamp = now();
            foreach ($rows->chunk(250) as $chunk) {
                DB::table($table)->insert($chunk->map(fn ($row) => array_merge((array) $row, [
                    $locationColumn => $targetId,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ]))->all());
            }
        }
    }
}
