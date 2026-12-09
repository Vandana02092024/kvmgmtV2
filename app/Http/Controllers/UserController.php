<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Company;
use App\User;
use App\Location;
use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use App\User_location;
use App\User_email_location;

class UserController extends Controller
{
    protected $roles = ['Owner' => 'Owner', 'Admin' => 'Admin', 'Supervisor' => 'Supervisor', 'Employee' => 'Employee'];

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function (Request $request, Closure $next) {
            abort_unless(in_array($request->user()->role, ['Owner', 'Admin'], true), 403);

            return $next($request);
        });
    }

    private function locationOptions(): array
    {
        $locations = Location::query()->orderBy('location')->get(['id', 'location', 'status']);

        return [
            $locations->pluck('location', 'id'),
            $locations->mapWithKeys(function (Location $location) {
                $label = $location->location;
                if ((string) $location->status !== '1') {
                    $label .= ' (Archived)';
                }

                return [$location->id => $label];
            }),
            $locations->filter(fn (Location $location) => (string) $location->status === '1')->pluck('id')->all(),
        ];
    }

    private function companyOptions(): ?\Illuminate\Support\Collection
    {
        return Schema::hasColumn('users', 'company_id')
            ? Company::orderBy('name')->pluck('name', 'id')
            : null;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $users = \App\Support\SettingsRecordStatus::apply(User::with('company:id,name'), 'users.status')->get();
        // $users = \DB::table('users')
        //     ->leftJoin('user_locations', 'users.id', '=', 'user_locations.user')
        //     ->leftJoin('locations', 'locations.id', '=', 'user_locations.location')
        //     ->select('users.*', 'locations.location')
        //     ->get();
        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $roles = $this->roles;
        [$locations, $accessLocations, $activeLocationIds] = $this->locationOptions();
        $companies = $this->companyOptions();
        return view('users.create', compact('roles', 'locations', 'accessLocations', 'activeLocationIds', 'companies'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data = $request->validate($this->assignmentRules() + [
            'email' => ['required', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        DB::transaction(function () use ($request, $data) {
            $user = User::create($this->userDetails($request, $data) + [
                'email' => $data['email'],
                'password' => bcrypt($data['password']),
            ]);
            $this->syncLocations($user, $data);
        });

        return redirect()->route('user.create')->with('message', 'User has been added successfully!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);

        $roles = $this->roles;
        [$locations, $accessLocations, $activeLocationIds] = $this->locationOptions();
        $companies = $this->companyOptions();

        $module_data = array_filter(
            explode(',', (string) $user->module_access),
            'strlen'
        );

        $selLocations = User_location::where('user', $user->id)
            ->pluck('location', 'id')
            ->toArray();

        $selEmailLocations = User_email_location::where('user', $user->id)
            ->pluck('location', 'id')
            ->toArray();

        return view('users.edit', compact(
            'user',
            'roles',
            'locations',
            'accessLocations',
            'activeLocationIds',
            'companies',
            'selLocations',
            'selEmailLocations',
            'module_data'
        ));
    }



    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        DB::transaction(function () use ($request, $id) {
            $user = User::lockForUpdate()->findOrFail($id);
            $assignedIds = User_location::where('user', $user->id)->pluck('location')->all();
            $data = $request->validate($this->assignmentRules($assignedIds) + [
                'npassword' => ['nullable', 'string', 'min:6', 'confirmed'],
            ], [
                'npassword.min' => 'The password must be at least 6 characters.',
                'npassword.confirmed' => 'The password confirmation does not match.',
            ]);

            $details = $this->userDetails($request, $data);
            if ($request->filled('npassword')) {
                $details['password'] = bcrypt($data['npassword']);
            }
            $user->update($details);
            $this->syncLocations($user, $data);
        });

        return redirect()->route('user.index')->with('message', 'User has been updated successfully!');
    }

	public function userarchive($id , Request $request)
    {
		
		$statusCode = $request->st;
		
		
		if($statusCode == 1) {
		User::where('id', '=', $id)->update(['status'   => 0]);   
		return redirect()->route('user.index')->with('message','Archived successfully!');
			
		} else {
		User::where('id', '=', $id)->update(['status'   => 1]);   
		return redirect()->route('user.index')->with('message','Unarchived successfully!');
		}
    }
	
	/**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $user)
    {
        // $patient = Patient::where('agent', '=', $user->id)->get()->first();

        // if($patient){
        //     return redirect()->route('user.index')->with('message','User can not be deleted, as He/She is already assigned to a patient');
        // }else{
        //     $user->delete();
        //     return redirect()->route('user.index')->with('message','User has been deleted successfully!');
        // }
    }

    private function assignmentRules(array $assignedIds = []): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', Rule::in(array_keys($this->roles))],
            'company_id' => ['sometimes', 'nullable', 'integer', 'exists:companies,id'],
            'location' => ['required', 'array', 'min:1'],
            'location.*' => ['integer', 'distinct', Rule::exists('locations', 'id')->where(
                fn ($query) => $query->where(fn ($available) => $available->where('status', '1')->orWhereIn('id', $assignedIds))
            )],
            'email_location' => ['sometimes', 'array'],
            'email_location.*' => ['integer', 'distinct', 'exists:locations,id'],
            'moduleList' => ['sometimes', 'array'],
            'moduleList.*' => ['integer'],
        ];
    }

    private function userDetails(Request $request, array $data): array
    {
        $details = [
            'name' => $data['name'],
            'phone' => $request->input('phone'),
            'role' => $data['role'],
            'module_access' => implode(',', $data['moduleList'] ?? []),
            'claim' => $request->input('claim'),
        ];
        if (array_key_exists('company_id', $data)) {
            $details['company_id'] = $data['company_id'] ?: null;
        }

        return $details;
    }

    private function syncLocations(User $user, array $data): void
    {
        User_location::where('user', $user->id)->whereNotIn('location', $data['location'])->delete();
        foreach ($data['location'] as $locationId) {
            User_location::firstOrCreate(['user' => $user->id, 'location' => $locationId]);
        }

        if (!empty($data['email_location'])) {
            User_email_location::where('user', $user->id)->delete();
            foreach ($data['email_location'] as $locationId) {
                User_email_location::create(['user' => $user->id, 'location' => $locationId]);
            }
        }
    }
}
