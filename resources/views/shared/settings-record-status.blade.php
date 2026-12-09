@php
    $recordStatus = \App\Support\SettingsRecordStatus::mode();
    $statusQuery = request()->query();
    unset($statusQuery['record_status'], $statusQuery['page']);
    $statusAction = request()->segment(1) === 'asign_loaction' ? url()->current() : url('/'.request()->segment(1));
@endphp
<form method="GET" action="{{ $statusAction }}" class="kv-settings-status-filter" aria-label="Filter records by status">
    @foreach($statusQuery as $statusKey => $statusValue)
        @if(is_scalar($statusValue))<input type="hidden" name="{{ $statusKey }}" value="{{ $statusValue }}">@endif
    @endforeach
    @if(request()->segment(1) === 'asign_loaction' && !isset($statusQuery['location']) && request('location'))
        <input type="hidden" name="location" value="{{ request('location') }}">
    @endif
    <div class="kv-settings-status-field">
        <label class="sr-only" for="settings-record-status">Record status</label>
        <select class="form-control" id="settings-record-status" name="record_status" onchange="this.form.requestSubmit()">
            <option value="active" @selected($recordStatus === 'active')>Active</option>
            <option value="inactive" @selected($recordStatus === 'inactive')>Inactive / Archived</option>
            <option value="all" @selected($recordStatus === 'all')>All records</option>
        </select>
    </div>
</form>
<script>
(function (form) {
    const scope = form.closest('.container-fluid') || form.parentElement;

    function placeBesideSearch(wrapper) {
        const search = wrapper && wrapper.querySelector('.dataTables_filter');
        if (!search || search.contains(form) || !scope.contains(search)) return;

        search.classList.add('kv-settings-table-search');
        const column = search.parentElement;
        if (column.matches('.col-sm-6') && column.parentElement.matches('.row')) {
            column.classList.add('kv-settings-search-column');
            column.parentElement.classList.add('kv-settings-table-toolbar');
        }
        search.appendChild(form);
    }

    $(document).on('init.dt.kvSettingsStatus', function (event, settings) {
        placeBesideSearch(settings.nTableWrapper);
    });
    $(function () {
        placeBesideSearch(scope.querySelector('.dataTables_wrapper'));
    });
})(document.currentScript.previousElementSibling);
</script>
