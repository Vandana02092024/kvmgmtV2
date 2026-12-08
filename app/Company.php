<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = ['name', 'logo_path'];

    public function locations()
    {
        return $this->hasMany(Location::class);
    }

    public static function forUserLocation(User $user, ?int $locationId): ?self
    {
        if (!\Illuminate\Support\Facades\Schema::hasColumn('locations', 'company_id')) {
            return null;
        }

        $assigned = Location::query()
            ->join('user_locations', 'user_locations.location', '=', 'locations.id')
            ->where('user_locations.user', $user->id)
            ->where('locations.status', '1');

        if ($locationId) {
            $location = (clone $assigned)->where('locations.id', $locationId)->first(['locations.company_id']);
            if ($location) {
                return $location->company_id ? self::find($location->company_id) : null;
            }
        }

        $companyIds = $assigned->distinct()->pluck('locations.company_id');
        return $companyIds->count() === 1 && $companyIds->first() ? self::find($companyIds->first()) : null;
    }

    public function logoUrl(): ?string
    {
        return $this->logo_path
            ? route('company.logo', ['company' => $this, 'v' => basename($this->logo_path)])
            : null;
    }
}
