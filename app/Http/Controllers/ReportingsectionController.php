<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests;
use App\Http\Requests\SalesectionRequest;
use App\User;
use App\User_location;
use App\Location;
use App\Salesection;
use App\Sale;
use App\Discount;
use App\Adjustment;
use App\Receipt;
use App\Sale_location;
use App\Discount_location;
use App\Adjustment_location;
use App\Receipt_location;
use Mail;
use Session;
use Validator;
use PDF;
use Storage;

class ReportingsectionController extends Controller
{
        /**
     * Display a listing of the resource.
     *discounts
     * @return \Illuminate\Http\Response


     */

public function index(\App\Services\SalesReport\ReportingData $reporting)
    {
        $stores = $reporting->stores(Auth::id());
        $locationId = $stores->contains('id', Session::get('location_id')) ? Session::get('location_id') : $stores->first()?->id;
        $location = $stores->pluck('location', 'id');
        $locationName = $location[$locationId] ?? 'No assigned location';
        $categories = $reporting->categories();
        [$sales, $discount, $adjustment, $receipt] = [$categories['sale'], $categories['dis'], $categories['adj'], $categories['rec']];
        $sorting = ['Day', 'Week', 'Month', 'Year'];
        $sorting1 = ['Amount & Unit', 'Amount', 'Unit'];
        $today = new \DateTimeImmutable('today');
        $todayKey = $today->format('Y-m-d');
        $recentStart = $today->modify('-30 days');
        $latest = DB::table('salesections')->where('location_id', $locationId)
            ->whereIn('nameDep', ['sale', 'dis', 'adj', 'rec'])->where('dataDate', '<=', $todayKey)
            ->where(function ($query) { $query->where('amount', '<>', '')->orWhere('unit', '<>', ''); })->max('dataDate');
        $reportEnd = $latest && $latest < $recentStart->format('Y-m-d') ? new \DateTimeImmutable($latest) : $today;
        $reportStart = $reportEnd->modify('-30 days')->format('m-d-Y');
        $reportEnd = $reportEnd->format('m-d-Y');

        $monthStart = $today->modify('first day of this month');
        $weekStart = $today->modify('-' . (((int) $today->format('w') + 1) % 7) . ' days');
        $currentData = $reporting->summary($locationId, $todayKey, $todayKey);
        $currentMonth = $reporting->summary($locationId, $monthStart->format('Y-m-d'), $todayKey);
        $currentYear = $reporting->summary($locationId, $today->format('Y-01-01'), $todayKey);
        $preWeek = $reporting->summary($locationId, $weekStart->modify('-7 days')->format('Y-m-d'), $weekStart->modify('-1 day')->format('Y-m-d'));
        $preMonth = $reporting->summary($locationId, $monthStart->modify('-1 month')->format('Y-m-d'), $monthStart->modify('-1 day')->format('Y-m-d'));
        $preYear = $reporting->summary($locationId, $today->modify('-1 year')->format('Y-01-01'), $today->modify('-1 year')->format('Y-12-31'));

        return view('reportingsections.index', compact('sales', 'discount', 'adjustment', 'receipt', 'location', 'locationId',
            'locationName', 'sorting', 'sorting1', 'currentData', 'currentMonth', 'currentYear', 'preWeek', 'preMonth', 'preYear',
            'reportStart', 'reportEnd'));
    }

    public function create()
    {

		return view('reportingsections.create');
	}
    public function store(SalesectionRequest $request)
    {
	return redirect()->route('reportingsection.create');

    }
    public function show($id)
    {
    }
    public function edit($id)
    {
		return view('reportingsections.create');
    }
    public function update(Request $request )
    {

    }
    public function destroy(Salesection $salesection)
    {
      return redirect()->route('reportingsection.index');
    }

	public function chartData(Request $request)
    {
        return response()->json($this->reportData($request)['charts']['overview']);
    }

    public function viewReportingData(Request $request)
    {
        $report = $this->reportData($request);
        $table = view('reportingsections.table', $report);
        return $request->wantsJson()
            ? response()->json(['table' => $table->render(), 'charts' => $report['charts'], 'count' => count($report['reportRows'])])
            : $table;
    }

    public function linechartData(Request $request)
    {
        return response()->json($this->reportData($request)['charts']['sales']);
    }

    public function linechartUnit(Request $request)
    {
        return response()->json($this->reportData($request)['charts']['units']);
    }

    public function printReportData($start, $end, $sortBy, $sortBy1, $location = '0', $sale = '0', $dis = '0', $adj = '0', $rec = '0')
    {
        $filters = compact('sortBy', 'sortBy1', 'location', 'sale', 'dis', 'adj', 'rec') + ['strDate' => $start, 'endDate' => $end];
        $report = app(\App\Services\SalesReport\ReportingData::class)->build($filters, Auth::id());
        return view('reportingsections.printReportData', $report + compact('start', 'end'));
    }

    private function reportData(Request $request): array
    {
        return app(\App\Services\SalesReport\ReportingData::class)->build($request->all(), Auth::id());
    }
}