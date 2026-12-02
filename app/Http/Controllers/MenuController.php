<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Menu;
use App\MenuLocation;
use Illuminate\Support\Facades\DB;
use Session;
class MenuController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('menus.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('menus.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function dashboard(Request $request, \App\Services\DashboardData $dashboard)
    {
      $user = $request->user();
      $locationId = Session::get('location_id');
      $stores = DB::table('locations')->where('status', '1')
        ->whereIn('id', DB::table('user_locations')->where('user', $user->id)->select('location'))
        ->orderBy('location')->get();
      $canViewCompany = in_array($user->role, ['Owner', 'Admin'], true);
      [$dashboardIsCompany, $dashboardStore, $dashboardLocations] = $dashboard::scope(
        $stores, $locationId, $request->query('location_scope'), $canViewCompany
      );
      $locationIds = $dashboardLocations->pluck('id')->all();
      $weekDate = $request->query('week');
      abort_unless($weekDate === null || is_string($weekDate), 422);
      [$start, $end] = $dashboard::week($weekDate);
      $weekStart = $start->format('Y-m-d');
      $weekEnd = $end->format('Y-m-d');
      $dashboardWorkspaceMatches = $dashboardStore && (string) $dashboardStore->id === (string) $locationId;
      $modules = array_map('trim', explode(',', (string) $user->module_access));
      $dashboardCanSeeSales = $canViewCompany || in_array('1', $modules, true);
      $dashboardCanSeeLabor = $canViewCompany || in_array('2', $modules, true);
      $data = compact('dashboardStore', 'dashboardLocations', 'dashboardWorkspaceMatches', 'canViewCompany', 'dashboardCanSeeSales', 'dashboardCanSeeLabor');

      $data['menus']=  MenuLocation::select(['menus.id','menus.name','menus.icon','menus.route'])->distinct()->join('menus', 'menus.id', '=', 'menu_locations.menu_id')
        ->join('locations', 'locations.id', '=', 'menu_locations.location_id')->whereIn('menu_locations.location_id',$locationIds)
          ->where('locations.status','1')
          ->where('menus.status',1)
        ->where('menu_locations.status',1)
        ->get();

      // Read-only values for the dashboard presentation. Operational writes remain
      // in their existing feature controllers and routes.
      $data['dashboardWeekStart'] = $weekStart;
      $data['dashboardWeekEnd'] = $weekEnd;
      $data['dashboardCalendarWeek'] = $end->format('W');
      $weekly = DB::table('salesections')->whereIn('location_id', $locationIds)->whereBetween('dataDate', [$weekStart, $weekEnd]);
      $sales = (clone $weekly)->where('nameDep', 'sale')->where('amount', '<>', '');
      $data['dashboardStoreWeek'] = $dashboardStore ? (clone $weekly)->where('storeNo', '>', 0)
        ->orderByDesc('dataDate')->value('storeNo') : null;
      $data['dashboardGrossSales'] = (clone $sales)->sum('amount');
      $data['dashboardHasSales'] = (clone $sales)->exists();
      $labor = $dashboardCanSeeLabor ? $dashboard->weeklyLabor($locationIds, $weekStart, $weekEnd) : [];
      $coveredSales = (clone $weekly)->whereIn('location_id', array_keys($labor));
      $receipts = (clone $coveredSales)->where('nameDep', 'rec')->groupBy('location_id')
        ->selectRaw('location_id, SUM(amount) AS total')->pluck('total', 'location_id');
      $tax = (clone $coveredSales)->where('nameDep', 'adj')->where('nameId', 9)->groupBy('location_id')
        ->selectRaw('location_id, SUM(amount) AS total')->pluck('total', 'location_id');
      $ratioSales = $ratioCost = $ratioStores = 0;
      foreach ($labor as $storeId => $cost) {
        $net = ($receipts[$storeId] ?? 0) - ($tax[$storeId] ?? 0);
        if ($net <= 0) continue;
        $ratioSales += $net;
        $ratioCost += $cost;
        $ratioStores++;
      }
      $data['dashboardLaborTotal'] = array_sum($labor);
      $data['dashboardLaborCoverage'] = count($labor);
      $data['dashboardLaborRatioStores'] = $ratioStores;
      $data['dashboardLaborRatio'] = $dashboardCanSeeSales && $ratioSales > 0 ? $ratioCost / $ratioSales * 100 : null;
      $data['dashboardStoreTotals'] = (clone $sales)->groupBy('location_id')
        ->selectRaw('location_id, SUM(amount) AS total')->pluck('total', 'location_id');

      $data['dashboardProblemsByStore'] = DB::table('customer_problems')
        ->whereIn('location', $locationIds)->where('status', 'Not Resolved')
        ->groupBy('location')->selectRaw('location, COUNT(*) AS total')->pluck('total', 'location');
      $data['dashboardClaimsByStore'] = DB::table('reimbursements')
        ->whereIn('location_id', $locationIds)
        ->whereIn('status', ['Pending', 'Approved Pending', 'Approval Pending', 'Payment Pending'])
        ->groupBy('location_id')->selectRaw('location_id, COUNT(*) AS total')->pluck('total', 'location_id');
      $data['dashboardOpenProblems'] = $data['dashboardProblemsByStore']->sum();
      $data['dashboardPendingClaims'] = $data['dashboardClaimsByStore']->sum();

      $dailySalesRows = (clone $sales)
        ->select('dataDate', DB::raw('SUM(amount) as total'))
        ->groupBy('dataDate')->get();
      $dailySales = [];
      for ($day = 0; $day < 7; $day++) {
        $date = (new \DateTimeImmutable($weekStart))->modify('+'.$day.' days');
        $dailySales[$date->format('Y-m-d')] = [
          'label' => $date->format('D'),
          'amount' => null,
        ];
      }
      foreach ($dailySalesRows as $dailySalesRow) {
        $date = date('Y-m-d', strtotime($dailySalesRow->dataDate));
        if (isset($dailySales[$date])) {
          $dailySales[$date]['amount'] = (float) $dailySalesRow->total;
        }
      }
      $data['dashboardDailySales'] = array_values($dailySales);

      $data['dashboardCategoryRevenue'] = DB::table('salesections')
        ->join('sales', 'sales.id', '=', 'salesections.nameId')
        ->select('sales.name', DB::raw('SUM(salesections.amount) as amount'))
        ->whereIn('salesections.location_id', $locationIds)->where('salesections.nameDep', 'sale')
        ->whereBetween('salesections.dataDate', [$weekStart, $weekEnd])
        ->where('salesections.amount', '<>', '')
        ->groupBy('sales.id', 'sales.name')->orderBy('amount', 'desc')->limit(4)->get();

      $data['dashboardPayrollHistory'] = $dashboardCanSeeLabor ? DB::table('laborheadersections')
        ->whereIn('location_id', $locationIds)->where('end_date', '<=', $weekEnd)
        ->selectRaw('start_date, end_date, SUM(total_amount) AS total_amount, COUNT(DISTINCT location_id) AS store_count')
        ->groupBy('start_date', 'end_date')->orderByDesc('end_date')->orderByDesc('start_date')->limit(4)
        ->get()->reverse()->values() : collect();
      $data['dashboardRecentProblems'] = DB::table('customer_problems')
        ->join('locations', 'locations.id', '=', 'customer_problems.location')
        ->select('customer_problems.id', 'customer_problems.location as location_id', 'locations.location as locationName', 'locations.location_code as locationCode', 'customer_problems.customer_name', 'customer_problems.customer_last_name', 'customer_problems.problem', 'customer_problems.status', 'customer_problems.filled_date', 'customer_problems.created_at')
        ->whereIn('customer_problems.location', $locationIds)->orderBy('customer_problems.created_at', 'desc')->limit(4)->get();
      $data['dashboardSalesHistory'] = DB::table('salesections')
        ->join('locations', 'locations.id', '=', 'salesections.location_id')
        ->select('salesections.location_id', 'locations.location as locationName', 'salesections.storeNo', DB::raw('MAX(salesections.dataDate) as dataDate'), DB::raw('MAX(salesections.id) as recordId'), DB::raw('SUM(salesections.amount) as amount'))
        ->whereIn('salesections.location_id', $locationIds)->where('salesections.nameDep', 'sale')
        ->groupBy('salesections.location_id', 'locations.location', 'salesections.storeNo', DB::raw('DATE_SUB(salesections.dataDate, INTERVAL MOD(DAYOFWEEK(salesections.dataDate), 7) DAY)'))
        ->where('salesections.dataDate', '<=', $weekEnd)->orderBy('dataDate', 'desc')->limit(4)->get();

      $data['dashboardLocationCount'] = count($locationIds);
      $data['dashboardIsCompany'] = $dashboardIsCompany;


        return view('home',$data);
    }
}
