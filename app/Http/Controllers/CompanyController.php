<?php

namespace App\Http\Controllers;

use App\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizeSettings($request);
        return view('companies.index', ['companies' => Company::orderBy('name')->get()]);
    }

    public function create(Request $request)
    {
        $this->authorizeSettings($request);
        return view('companies.form', ['company' => new Company()]);
    }

    public function edit(Request $request, Company $company)
    {
        $this->authorizeOwner($request);
        return view('companies.form', compact('company'));
    }

    public function store(Request $request)
    {
        $this->authorizeSettings($request);
        return $this->save($request, new Company());
    }

    public function update(Request $request, Company $company)
    {
        $this->authorizeOwner($request);
        return $this->save($request, $company);
    }

    public function destroy(Request $request, Company $company)
    {
        $this->authorizeOwner($request);
        $logoPath = DB::transaction(function () use ($company) {
            $record = Company::lockForUpdate()->findOrFail($company->id);
            if (Schema::hasColumn('users', 'company_id') && $record->users()->exists()) {
                throw ValidationException::withMessages([
                    'company_delete' => 'This company is assigned to users. Reassign them or clear their company in Settings → Users before deleting it.',
                ]);
            }

            // The earlier location-assignment feature used a restrictive FK.
            $record->locations()->update(['company_id' => null]);
            $record->delete();

            return $record->logo_path;
        });

        if ($logoPath) {
            Storage::disk('local')->delete($logoPath);
        }

        return redirect()->route('company.index')->with('message', 'Company deleted.');
    }

    public function logo(Request $request, Company $company)
    {
        abort_unless($this->canManage($request) || (string) $request->user()->company_id === (string) $company->id, 404);

        $disk = Storage::disk('local');
        abort_unless($company->logo_path && $disk->exists($company->logo_path), 404);
        return $disk->response($company->logo_path, null, [
            'Cache-Control' => 'private, no-cache',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function save(Request $request, Company $company)
    {
        $request->merge(['name' => is_string($request->input('name')) ? trim($request->input('name')) : $request->input('name')]);
        $nameRule = Rule::unique('companies', 'name');
        if ($company->exists) {
            $nameRule->ignore($company);
        }
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', $nameRule],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048', 'dimensions:max_width=2000,max_height=2000'],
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

    private function authorizeOwner(Request $request): void
    {
        abort_unless($request->user()?->role === 'Owner', 403);
    }

    private function canManage(Request $request): bool
    {
        return in_array($request->user()?->role, ['Owner', 'Admin'], true);
    }
}
