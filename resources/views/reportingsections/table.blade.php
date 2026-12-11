@php
    $reportLocations = collect($allLocations)->map(fn ($store) => ['id' => $store->id, 'name' => $store->location])->values();
    $reportDepartments = compact('Sales', 'Discounts', 'Adjustments', 'Receipts');
@endphp
<table id="example" class="table display kv-report-table" style="width:100%">
    <thead><tr><th scope="col"><span class="sr-only">Details</span></th><th scope="col">Period</th>
        @foreach($reportLocations as $store)<th scope="col">{{ $store['name'] }}</th>@endforeach
    </tr></thead>
</table>
<script>
(function ($) {
    var rows = @json($reportRows);
    var stores = @json($reportLocations);
    var departments = @json($reportDepartments);
    var order = @json($departmentArr);
    var tableElement = $('#report_data #example');
    if (!$.fn.DataTable) {
        var body = $('<tbody>').appendTo(tableElement);
        rows.forEach(function (row) {
            var tr = $('<tr>').appendTo(body);
            $('<td>').appendTo(tr);
            $('<td>').text(row.sortBy).appendTo(tr);
            stores.forEach(function (store) { $('<td>').text(row['location_' + store.id] ?? '—').appendTo(tr); });
        });
        if (!rows.length) $('<tr>').append($('<td>').attr('colspan', stores.length + 2).text('No results for these filters.')).appendTo(body);
        return;
    }
    var safeText = $.fn.dataTable.render.text();
    var columns = [
        {data:null, orderable:false, searchable:false, defaultContent:'<button type="button" class="kv-report-detail-toggle" aria-label="Show period details" aria-expanded="false">+</button>'},
        {data:'sortBy', defaultContent:'—', render:function (label, type, row) {
            return type === 'sort' || type === 'type' ? row.periodKey : safeText.display(label);
        }}
    ];
    stores.forEach(function (store) { columns.push({data:'location_' + store.id, defaultContent:'—', render:safeText}); });
    var table = tableElement.DataTable({
        data:rows, columns:columns, scrollX:true, order:[[1,'desc']],
        language:{emptyTable:'No results for these filters.', zeroRecords:'No matching rows.'},
        initComplete:function () {
            $(this.api().table().container()).find('.dataTables_scrollBody')
                .attr({tabindex:'0', role:'region', 'aria-label':'Scroll to more report columns'});
        }
    });
    tableElement.on('click', '.kv-report-detail-toggle', function () {
        var button = $(this), row = table.row(button.closest('tr'));
        if (row.child.isShown()) {
            row.child.hide();
            button.attr({'aria-expanded':'false','aria-label':'Show period details'}).text('+');
            return;
        }
        var details = $('<table class="table kv-report-detail-table">');
        var heading = $('<tr>').append($('<th scope="col">').text('Department')).appendTo($('<thead>').appendTo(details));
        stores.forEach(function (store) { $('<th scope="col">').text(store.name).appendTo(heading); });
        var body = $('<tbody>').appendTo(details), values = row.data();
        order.forEach(function (department) {
            var items = departments[department] || {};
            var keys = Object.keys(items).filter(function (key) {
                return stores.some(function (store) {
                    return Object.prototype.hasOwnProperty.call(values['location_' + store.id + '_' + department] || {}, key);
                });
            });
            if (!keys.length) return;
            $('<tr>').append($('<th scope="rowgroup">').attr('colspan', stores.length + 1).text(department)).appendTo(body);
            keys.forEach(function (key) {
                var tr = $('<tr>').append($('<th scope="row">').text(items[key])).appendTo(body);
                stores.forEach(function (store) {
                    var amounts = values['location_' + store.id + '_' + department] || {};
                    $('<td>').text(amounts[key] ?? '—').appendTo(tr);
                });
            });
        });
        row.child(details).show();
        button.attr({'aria-expanded':'true','aria-label':'Hide period details'}).text('−');
    });
}(jQuery));
</script>
