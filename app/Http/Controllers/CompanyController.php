<?php

namespace App\Http\Controllers;

use App\Company;
use App\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizeSettings($request);
        return view('companies.index', ['companies' => Company::with('locations:id,company_id,location')->orderBy('name')->get()]);
    }

    public function create(Request $request)
    {
        $this->authorizeSettings($request);
        return $this->form(new Company());
    }

    public function edit(Request $request, Company $company)
    {
        $this->authorizeSettings($request);
        return $this->form($company);
    }

    public function store(Request $request)
    {
        return $this->save($request, new Company());
    }

    public function update(Request $request, Company $company)
    {
        return $this->save($request, $company);
    }

    public function logo(Request $request, Company $company)
    {
        abort_unless($this->canManage($request) || $company->locations()
            ->where('locations.status', '1')
            ->whereIn('locations.id', DB::table('user_locations')->where('user', $request->user()->id)->select('location'))
            ->exists(), 404);

        $disk = Storage::disk('local');
        abort_unless($company->logo_path && $disk->exists($company->logo_path), 404);
        return $disk->response($company->logo_path, null, [
            'Cache-Control' => 'private, no-cache',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function form(Company $company)
    {
        $locations = Location::query()->where(function ($query) use ($company) {
            $query->where(function ($available) {
                $available->whereNull('company_id')->where('status', '1');
            });
            if ($company->exists) {
                $query->orWhere('company_id', $company->id);
            }
        })->orderBy('location')->get(['id', 'location', 'location_code', 'company_id', 'status']);

        return view('companies.form', compact('company', 'locations'));
    }

    private function save(Request $request, Company $company)
    {
        $this->authorizeSettings($request);
        $request->merge(['name' => is_string($request->input('name')) ? trim($request->input('name')) : $request->input('name')]);
        $nameRule = Rule::unique('companies', 'name');
        if ($company->exists) {
            $nameRule->ignore($company);
        }
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', $nameRule],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048', 'dimensions:max_width=2000,max_height=2000'],
            'locations' => ['sometimes', 'array'],
            'locations.*' => ['integer', 'distinct', 'exists:locations,id'],
        ]);

        $disk = Storage::disk('local');
        $newLogo = $request->file('logo')?->store('company-logos', 'local');
        if ($newLogo === false) {
            return back()->withInput()->withErrors(['logo' => 'The logo could not be saved. Please try again.']);
        }
        try {
            $oldLogo = DB::transaction(function () use ($company, $data, $newLogo) {
                $record = $company->exists ? Company::lockForUpdate()->findOrFail($company->id) : $company;
                $oldLogo = $record->logo_path;
                $record->name = $data['name'];
                if ($newLogo) {
                    $record->logo_path = $newLogo;
                }
                $record->save();

                $selected = $data['locations'] ?? [];
                $locations = Location::whereIn('id', $selected)->orderBy('id')->lockForUpdate()->get();
                if ($locations->count() !== count($selected) || $locations->contains(function ($location) use ($record) {
                    return $location->company_id !== null
                        ? (int) $location->company_id !== (int) $record->id
                        : (string) $location->status !== '1';
                })) {
                    throw ValidationException::withMessages(['locations' => 'A selected location is no longer available. Review the assignments and try again.']);
                }

                $record->locations()->whereNotIn('id', $selected)->update(['company_id' => null]);
                Location::whereIn('id', $selected)->update(['company_id' => $record->id]);

                return $oldLogo;
            });
        } catch (\Throwable $exception) {
            if ($newLogo) {
                $disk->delete($newLogo);
            }
            throw $exception;
        }

        if ($newLogo && $oldLogo) {
            $disk->delete($oldLogo);
        }

        return redirect()->route('company.index')->with('message', 'Company settings saved.');
    }

    private function authorizeSettings(Request $request): void
    {
        abort_unless($this->canManage($request), 403);
    }

    private function canManage(Request $request): bool
    {
        return in_array($request->user()?->role, ['Owner', 'Admin'], true);
    }
}
