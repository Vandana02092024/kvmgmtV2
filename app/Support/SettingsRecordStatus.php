<?php

namespace App\Support;

class SettingsRecordStatus
{
    public static function mode(): string
    {
        $request = request();
        $value = $request->query('record_status', $request->attributes->get('settings_record_status', 'active'));
        validator(['record_status' => $value], ['record_status' => ['required', 'string', 'in:active,inactive,all']])->validate();
        return $value;
    }

    /** Apply only to settings listings, never to operational/history queries. */
    public static function apply($query, string $column = 'status', $editingId = null)
    {
        $request = request();
        if ($editingId !== null && !$request->query->has('record_status')) {
            $idColumn = str_contains($column, '.') ? substr($column, 0, strrpos($column, '.')) . '.id' : 'id';
            $status = (clone $query)->where($idColumn, $editingId)->value($column);
            if ($status !== null && (string) $status !== '1') {
                $request->attributes->set('settings_record_status', 'inactive');
            }
        }
        return match (self::mode()) {
            'active' => $query->where($column, '1'),
            'inactive' => $query->where($column, '<>', '1'),
            default => $query,
        };
    }
}
