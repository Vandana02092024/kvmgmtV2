@extends('layouts.layout')

@section('content')
@php
    $dashboardStoreCode = (string) ($dashboardStore->location_code ?? '');
    $dashboardStoreDigits = preg_replace('/\D+/', '', $dashboardStoreCode);
    $dashboardStoreBadge = $dashboardIsCompany ? 'ALL' : (strlen($dashboardStoreDigits) >= 3 ? substr($dashboardStoreDigits, -3) : ($dashboardStoreCode ?: 'KV'));
    $maxDailySales = 0;
    foreach ($dashboardDailySales as $daySales) $maxDailySales = max($maxDailySales, $daySales['amount']);
    $maxCategoryRevenue = 0;
    foreach ($dashboardCategoryRevenue as $category) $maxCategoryRevenue = max($maxCategoryRevenue, $category->amount);
    $maxPayroll = 0;
    foreach ($dashboardPayrollHistory as $payrollWeek) $maxPayroll = max($maxPayroll, $payrollWeek->total_amount);
@endphp

<section id="dashboard-page" class="wrap kv-dashboard">
    <div class="container-fluid">
        <div class="kv-dashboard-context">
            <div class="kv-store-identity">
                <span class="kv-store-badge">{{ $dashboardStoreBadge }}</span>
                <div>
                    <h1>{{ $dashboardIsCompany ? 'Company Dashboard' : ($dashboardStore->location ?? 'Store Dashboard') }} @if($dashboardIsCompany)<small>ASSIGNED LOCATIONS</small>@elseif($dashboardLocationCount == 1)<small>{{ $dashboardStoreCode }}</small>@if($dashboardWorkspaceMatches)<span class="kv-store-active"><i class="fa fa-check-circle"></i>Active workspace</span>@endif @endif</h1>
                    <p>{{ $dashboardIsCompany ? 'Sales, labor, and operations across your assigned stores' : 'Franchise Entity: '.($dashboardStore->entity_name ?: 'KV Management LLC') }} <span>·</span> {{ $dashboardLocationCount }} location{{ $dashboardLocationCount == 1 ? '' : 's' }}</p>
                </div>
            </div>
            <div class="kv-dashboard-tools">
                <span class="kv-period-chip"><i class="fa fa-calendar"></i> Calendar Week <strong>{{ $dashboardCalendarWeek }}</strong></span>
                @if(!$dashboardIsCompany && $dashboardLocationCount == 1 && $dashboardStoreWeek)
                    <span class="kv-period-chip kv-period-store"><i class="fa fa-calendar-check-o"></i> Store Week <strong>{{ $dashboardStoreWeek }}</strong></span>
                @endif
                <span class="kv-period-date">{{ date('m-d-Y', strtotime($dashboardWeekStart)) }} – {{ date('m-d-Y', strtotime($dashboardWeekEnd)) }}</span>
            </div>
        </div>

        <div class="kv-dashboard-selection">
            <form method="GET" action="{{ url('/dashboard') }}">
                @if($dashboardStore)<input type="hidden" name="location_scope" value="{{ $dashboardStore->id }}">@endif
                <label for="dashboard-week">Reporting week</label>
                <input type="date" id="dashboard-week" name="week" class="form-control" value="{{ $dashboardWeekStart }}" required>
                <button type="submit" class="v-btn v-btn-primary">Apply week</button>
                @if(request()->has('week'))<a href="{{ url('/dashboard') . ($dashboardStore ? '?location_scope='.$dashboardStore->id : '') }}">Current week</a>@endif
            </form>
            @if($dashboardIsCompany)
                <a class="kv-panel-link" href="{{ url('/reportingsection') }}"><i class="fa fa-bar-chart"></i> Reports &amp; Analytics</a>
            @elseif($canViewCompany)
                <a class="kv-panel-link" href="{{ url('/dashboard') . (request()->has('week') ? '?week='.$dashboardWeekStart : '') }}"><i class="fa fa-building-o"></i> Company Dashboard</a>
            @endif
        </div>
        @if($dashboardStore && !$dashboardWorkspaceMatches)
            <div class="alert alert-info kv-dashboard-switch">
                <span>Viewing {{ $dashboardStore->location }}. Switch the workspace to use this store’s operational links.</span>
                <form method="POST" action="{{ url('/setlocation') }}?dashboard=1">
                    @csrf
                    <input type="hidden" name="location" value="{{ $dashboardStore->id }}">
                    <input type="hidden" name="week" value="{{ $dashboardWeekStart }}">
                    <button class="v-btn v-btn-primary" type="submit">Switch to this store</button>
                </form>
            </div>
        @endif
        <div class="kv-kpi-grid">
            @if($dashboardCanSeeSales)
            <article class="kv-kpi-card kv-kpi-sales">
                <div class="kv-kpi-top"><span>Weekly Gross Sales</span><i class="fa fa-usd"></i></div>
                <strong>{{ $dashboardHasSales ? '$'.number_format($dashboardGrossSales, 2) : '—' }}</strong>
                <small>{{ $dashboardHasSales ? 'Recorded sales for this week' : 'No sales recorded for this week' }}</small>
            </article>
            @endif
            @if($dashboardCanSeeLabor)
            <article class="kv-kpi-card kv-kpi-labor">
                <div class="kv-kpi-top"><span>Labor Ratio</span><i class="fa fa-users"></i></div>
                <strong>{{ $dashboardLaborRatio === null ? '—' : number_format($dashboardLaborRatio, 1).'%' }}</strong>
                <small>{{ $dashboardLaborCoverage ? '$'.number_format($dashboardLaborTotal, 2).' labor cost' : 'No labor entries for this week' }}</small>
                @if($dashboardLaborRatio !== null && $dashboardIsCompany)<small>Ratio covers {{ $dashboardLaborRatioStores }} of {{ $dashboardLocationCount }} stores</small>@endif
            </article>
            @endif
            <article class="kv-kpi-card kv-kpi-problems">
                <div class="kv-kpi-top"><span>Open Problem Tickets</span><i class="fa fa-exclamation-triangle"></i></div>
                <strong>{{ number_format($dashboardOpenProblems) }}</strong>
                <small>Currently unresolved</small>
            </article>
            <article class="kv-kpi-card kv-kpi-claims">
                <div class="kv-kpi-top"><span>Pending Claims</span><i class="fa fa-file-text-o"></i></div>
                <strong>{{ number_format($dashboardPendingClaims) }}</strong>
                <small>Awaiting next action</small>
            </article>
        </div>

        @if($dashboardCanSeeSales || $dashboardCanSeeLabor)
        <div class="kv-dashboard-chart-grid">
            @if($dashboardCanSeeSales)
            <article class="kv-dashboard-panel kv-daily-panel">
                <div class="kv-panel-heading"><div><h2>Daily Revenue Pace &amp; Intake</h2><p>Sales entered during the Saturday–Friday cycle</p></div><span class="kv-live-tag">Week {{ $dashboardCalendarWeek }}</span></div>
                @if($dashboardHasSales)
                <div class="kv-bar-chart" aria-label="Daily gross sales chart">
                    @foreach($dashboardDailySales as $daySales)
                        @php $barHeight = $maxDailySales > 0 ? max(0, ($daySales['amount'] / $maxDailySales) * 100) : 0; @endphp
                        <div class="kv-bar-column" title="{{ $daySales['label'] }}: {{ $daySales['amount'] === null ? 'No entry' : '$'.number_format($daySales['amount'], 2) }}">
                            <span class="kv-bar-value">{{ $daySales['amount'] === null ? '—' : '$'.number_format($daySales['amount'], 0) }}</span>
                            <div class="kv-bar-track"><span style="height: {{ $barHeight }}%" @if(!$barHeight) hidden @endif></span></div>
                            <small>{{ $daySales['label'] }}</small>
                        </div>
                    @endforeach
                </div>
                <div class="kv-chart-foot"><span>Weekly total <strong>{{ $dashboardHasSales ? '$'.number_format($dashboardGrossSales, 2) : '—' }}</strong></span><span class="kv-chart-foot-status"><i class="fa fa-check-circle"></i> {{ $dashboardIsCompany ? 'Assigned locations' : $dashboardStore->location }}</span></div>
                @else
                    <div class="kv-empty-chart"><i class="fa fa-bar-chart"></i><span>No daily sales recorded for this week.</span></div>
                @endif
            </article>

            <article class="kv-dashboard-panel kv-category-panel">
                <div class="kv-panel-heading"><div><h2>Category Revenue</h2><p>Sales categories this week</p></div></div>
                @if(count($dashboardCategoryRevenue))
                    <div class="kv-category-list">
                        @foreach($dashboardCategoryRevenue as $category)
                            @php $categoryWidth = $maxCategoryRevenue > 0 ? max(4, ($category->amount / $maxCategoryRevenue) * 100) : 0; @endphp
                            <div class="kv-category-row"><div><span>{{ $category->name }}</span><strong>${{ number_format($category->amount, 2) }}</strong></div><div class="kv-category-track"><span style="width: {{ $categoryWidth }}%"></span></div></div>
                        @endforeach
                    </div>
                @else
                    <div class="kv-empty-chart"><i class="fa fa-pie-chart"></i><span>No sales categories recorded for this week.</span></div>
                @endif
                @if($dashboardWorkspaceMatches)<a class="kv-panel-link" href="{{ url('/salesection') }}">View weekly sales <i class="fa fa-arrow-right"></i></a>@endif
            </article>

            @endif
            @if($dashboardCanSeeLabor)
            <article class="kv-dashboard-panel kv-payroll-panel">
                <div class="kv-panel-heading"><div><h2>Payroll History</h2><p>Recorded totals by pay period</p></div><span class="kv-chart-icon"><i class="fa fa-bar-chart"></i></span></div>
                @if(count($dashboardPayrollHistory))
                    <div class="kv-payroll-chart" aria-label="Recent recorded labor totals">
                        @foreach($dashboardPayrollHistory as $payrollWeek)
                            @php $payrollHeight = $maxPayroll > 0 ? max(0, ($payrollWeek->total_amount / $maxPayroll) * 100) : 0; @endphp
                            <div class="kv-payroll-column" title="{{ date('M j', strtotime($payrollWeek->start_date)) }} – {{ date('M j', strtotime($payrollWeek->end_date)) }}: ${{ number_format($payrollWeek->total_amount, 2) }} · {{ $payrollWeek->store_count }} location(s)">
                                <strong class="kv-bar-value">${{ number_format($payrollWeek->total_amount, 0) }}</strong>
                                <span style="height: {{ $payrollHeight * .8 }}%" @if(!$payrollHeight) hidden @endif></span>
                                <small>{{ date('M j', strtotime($payrollWeek->end_date)) }}</small>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="kv-empty-chart"><i class="fa fa-users"></i><span>No labor reports recorded yet.</span></div>
                @endif
                @if($dashboardWorkspaceMatches)<a class="kv-panel-link" href="{{ url('/laboursection') }}">View labor reports <i class="fa fa-arrow-right"></i></a>@endif
            </article>
            @endif
        </div>
        @endif

        @if($dashboardIsCompany)
            <article class="kv-dashboard-panel kv-location-directory">
                <div class="kv-panel-heading">
                    <div><h2>Franchise Locations</h2><p>Select a store to switch the workspace to that location.</p></div>
                    <span class="kv-live-tag">{{ $dashboardLocationCount }} LOCATIONS</span>
                </div>
                <div class="table-responsive">
                    <table class="table kv-location-table">
                        <thead><tr><th>RANK</th><th>LOCATION</th><th>LOCATION CODE</th><th>WEEKLY GROSS SALES</th><th>OPEN TICKETS</th><th>PENDING CLAIMS</th><th>WORKSPACE</th></tr></thead>
                        <tbody>
                        @forelse($dashboardLocations as $location)
                            <tr>
                                <td><span class="kv-location-rank">{{ $location->rank ?: $loop->iteration }}</span></td>
                                <td><strong>{{ $location->location }}</strong></td>
                                <td><span class="kv-location-code">{{ $location->location_code }}</span></td>
                                <td>{{ isset($dashboardStoreTotals[$location->id]) ? '$'.number_format($dashboardStoreTotals[$location->id], 2) : '—' }}</td>
                                <td>{{ $dashboardProblemsByStore[$location->id] ?? 0 }}</td>
                                <td>{{ $dashboardClaimsByStore[$location->id] ?? 0 }}</td>
                                <td><form method="POST" action="{{ url('/setlocation') }}?dashboard=1"><input type="hidden" name="week" value="{{ $dashboardWeekStart }}">{{ csrf_field() }}<input type="hidden" name="location" value="{{ $location->id }}"><button type="submit" class="kv-location-open">Open Dashboard <i class="fa fa-arrow-right"></i></button></form></td>
                            </tr>
                        @empty
                            <tr><td colspan="7">No active locations assigned.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </article>
        @endif

        @if($dashboardWorkspaceMatches)
        <div class="kv-operations-heading">
            <div><h2>Store Operations Menu</h2><p>Direct access to workflows. Use the location selector above to choose a store.</p></div>
            @if($dashboardCanSeeSales)<a class="v-btn v-btn-primary" href="{{ url('/salesection/create') }}"><i class="fa fa-plus"></i> Enter Weekly Sales</a>@endif
        </div>

        <div class="kv-module-grid" ng-controller="stats">
            @foreach($menus as $menu)
                @php
                    $showMenu = false;
                    if ($dashboardCanSeeSales && $menu->name == 'SALES') $showMenu = true;
                    elseif ($dashboardCanSeeLabor && $menu->name == 'LABOR') $showMenu = true;
                    elseif ($menu->name == 'SUPPLY ORDER') $showMenu = true;
                    elseif ($menu->name == 'CUSTOMER PROBLEM REPORTS') $showMenu = true;
                    elseif ($menu->name == 'CLAIM FORM') $showMenu = true;
                    elseif ($menu->name == 'CUSTOMER COMMUNICATIONS') $showMenu = true;
                    elseif ($dashboardCanSeeLabor && $menu->name == 'PAYROLL EMPLOYEE HISTORY') $showMenu = true;
                    elseif ($dashboardCanSeeSales && $menu->name == 'REPORTS AND ANALYTICS') $showMenu = true;
                    elseif ($canViewCompany && $menu->name == 'SETTINGS') $showMenu = true;
                @endphp
                @if($showMenu)
                    <a class="kv-module-card" href="{{ url('/'.$menu->route) }}">
                        <span class="kv-module-icon"><i class="{{ $menu->icon }}" aria-hidden="true"></i></span>
                        <span class="kv-module-copy"><strong>{{ $menu->name }}</strong><small>Open module <i class="fa fa-arrow-right"></i></small></span>
                    </a>
                @endif
            @endforeach
        </div>
        @endif

        @if(!$dashboardIsCompany)
        <div class="kv-dashboard-lower-grid">
            <article class="kv-dashboard-panel kv-list-panel">
                <div class="kv-panel-heading"><div><h2>Recent Customer Problem Reports</h2><p>Latest store reports and customer follow-up.</p></div>@if($dashboardWorkspaceMatches)<a href="{{ url('/report') }}">View all</a>@endif</div>
                @if(count($dashboardRecentProblems))
                    <div class="kv-recent-list">
                        @foreach($dashboardRecentProblems as $problem)
                            @if($dashboardWorkspaceMatches)<a class="kv-recent-row" href="{{ route('report.edit', $problem->id) }}">@else<div class="kv-recent-row">@endif
                                <span class="kv-recent-id">PR-{{ $problem->locationCode }}-{{ str_pad($problem->id, 4, '0', STR_PAD_LEFT) }}</span>
                                <span class="kv-recent-main"><strong>{{ trim($problem->customer_name.' '.$problem->customer_last_name) ?: 'Customer report' }}</strong><small>{{ $problem->problem }}</small></span>
                                <span class="kv-recent-meta"><b class="kv-status-pill">{{ $problem->locationName }} · {{ $problem->status ?: 'Open' }}</b><small>{{ date('M j, Y', strtotime($problem->filled_date ?: $problem->created_at)) }}</small></span>
                            @if($dashboardWorkspaceMatches)<i class="fa fa-angle-right"></i></a>@else</div>@endif
                        @endforeach
                    </div>
                @else
                    <div class="kv-empty-list">No customer problem reports for this location.</div>
                @endif
            </article>

            @if($dashboardCanSeeSales)
            <article class="kv-dashboard-panel kv-list-panel">
                <div class="kv-panel-heading"><div><h2>Weekly Sales History</h2><p>Saturday to Friday revenue records.</p></div>@if($dashboardWorkspaceMatches)<a href="{{ url('/salesection') }}">View all</a>@endif</div>
                @if(count($dashboardSalesHistory))
                    <div class="kv-recent-list kv-sales-history-list">
                        @foreach($dashboardSalesHistory as $salesWeek)
                            @if($dashboardWorkspaceMatches)<a class="kv-recent-row" href="{{ route('salesection.edit', 'record-'.$salesWeek->recordId) }}">@else<div class="kv-recent-row">@endif
                                <span class="kv-recent-id">Wk #{{ $salesWeek->storeNo }}</span>
                                <span class="kv-recent-main"><strong>{{ $salesWeek->locationName }} · Store week {{ $salesWeek->storeNo }}</strong><small>Updated {{ date('M j, Y', strtotime($salesWeek->dataDate)) }}</small></span>
                                <span class="kv-recent-meta"><strong>${{ number_format($salesWeek->amount, 2) }}</strong><small>Gross sales</small></span>
                            @if($dashboardWorkspaceMatches)<i class="fa fa-angle-right"></i></a>@else</div>@endif
                        @endforeach
                    </div>
                @else
                    <div class="kv-empty-list">No weekly sales reports have been entered yet.</div>
                @endif
            </article>
            @endif
        </div>
        @endif

        <footer class="kv-dashboard-footer"><span>KV MANAGEMENT LLC · Dry Cleaning Franchise Operations</span><span>Saturday to Friday reporting · {{ $dashboardLocationCount }} assigned locations</span></footer>
    </div>
</section>

@if(Session::has('message') && Session::get('message') !== 0)
    <div id="confirmpopup" class="modal fade import-csv kv-dashboard-notification" role="dialog">
        <div class="modal-dialog"><div class="modal-content">
            <div class="modal-header"><button type="button" class="close" data-dismiss="modal">&times;</button><h4 class="modal-title">Notification</h4></div>
            <div class="modal-body" id="getData">{{ Session::get('message') }}</div>
            <div class="modal-footer">{{ link_to_route('service.index', 'Read More...', null, ['class' => 'y-btn y-btn-primary outline']) }}</div>
        </div></div>
    </div>
    <script>$(function () { $('#confirmpopup').modal('show'); });</script>
@endif
@endsection
