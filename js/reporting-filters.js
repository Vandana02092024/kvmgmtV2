(function ($) {
    'use strict';

    $(function () {
        var form = $('#report-filters');
        if (!form.length) return;

        var base = form.data('baseUrl');
        var button = $('#submit_alert');
        var status = $('#report-status');
        var busy = false;
        var charts = {};

        function showStatus(message, error) {
            status.attr('data-state', error ? 'error' : 'info').text(message);
        }

        function dateKey(value) {
            var parts = /^(\d{2})-(\d{2})-(\d{4})$/.exec(value);
            if (!parts) return null;
            var month = Number(parts[1]), day = Number(parts[2]), year = Number(parts[3]);
            var date = new Date(Date.UTC(year, month - 1, day));
            if (date.getUTCFullYear() !== year || date.getUTCMonth() !== month - 1 || date.getUTCDate() !== day) return null;
            return parts[3] + parts[1] + parts[2];
        }

        function selected(id) {
            return ($('#' + id).val() || []).join(',') || '0';
        }

        function readFilters() {
            var start = $('#weeklyDatePicker').val().trim();
            var end = $('#weeklyDatePicker1').val().trim();
            var startKey = dateKey(start), endKey = dateKey(end);
            var sortBy = $('#sort-by').val(), sortBy1 = $('#sort-by1').val();
            var location = selected('loc');
            if (!startKey || !endKey) throw new Error('Enter valid start and end dates in MM-DD-YYYY format.');
            if (startKey > endKey) throw new Error('Start Date must be on or before End Date.');
            if (sortBy === '' || sortBy1 === '') throw new Error('Select a Sort By and Data By option.');
            if (location === '0') throw new Error('Select at least one location.');
            return {strDate:start, endDate:end, sortBy:sortBy, sortBy1:sortBy1, location:location,
                sale:selected('sales'), dis:selected('discount'), adj:selected('adjustment'), rec:selected('receipt'),
                _token:form.find('[name="_token"]').val()};
        }

        function clearPanel(panel) {
            if (charts[panel]) {
                charts[panel].clear();
                delete charts[panel];
            }
            if (panel === 'report_data') {
                var previous = $('#report_data #example');
                if ($.fn.dataTable && previous.length && $.fn.dataTable.isDataTable(previous[0])) previous.DataTable().destroy();
            }
        }

        function panelMessage(panel, message) {
            clearPanel(panel);
            $('#' + panel).empty().append($('<p class="kv-report-empty">').text(message));
        }

        function draw(panel, rows, render) {
            if (!Array.isArray(rows)) throw new Error('Invalid chart response');
            if (!rows.length) { panelMessage(panel, 'No chart data for these filters.'); return; }
            if (!window.AmCharts) throw new Error('Chart library unavailable');
            clearPanel(panel);
            $('#' + panel).empty();
            charts[panel] = render();
        }

        function loadReport() {
            if (busy) return;
            var filters;
            try { filters = readFilters(); }
            catch (error) { showStatus(error.message, true); return; }

            var panels = ['report_data', 'chartdiv', 'linechart-test1', 'linechart-test2'];
            var failures = 0;
            busy = true;
            button.prop('disabled', true).text('Applying…');
            form.attr('aria-busy', 'true');
            showStatus('Updating report…', false);

            panels.forEach(function (panel) { panelMessage(panel, 'Loading report data…'); });
            $.ajax({url:base + '/viewReportingData', method:'POST', dataType:'json', data:filters, timeout:45000, global:false})
                    .done(function (response) {
                        if (!response || typeof response.table !== 'string' || !response.charts) {
                            failures++;
                            panels.forEach(function (panel) { panelMessage(panel, 'The report response could not be read. Apply filters to retry.'); });
                            showStatus('The report response could not be read.', true);
                            return;
                        }
                        function renderPanel(panel, render) {
                            try { render(); } catch (error) {
                                failures++;
                                panelMessage(panel, 'Could not display this section. Apply filters to retry.');
                            }
                        }
                        renderPanel('report_data', function () { $('#report_data').html(response.table); });
                        var overview = response.charts.overview, sales = response.charts.sales, units = response.charts.units;
                        $('#report-overview-title').text(filters.sortBy1 === '2' ? 'Sales units by location' : 'Amounts by category and location');
                        renderPanel('chartdiv', function () {
                            draw('chartdiv', overview.graph_data, function () { return window.chart(overview.graph_data, overview.graphs, filters.sortBy1 === '2' ? '' : '$'); });
                        });
                        renderPanel('linechart-test1', function () {
                            draw('linechart-test1', sales.result, function () { return window.chartline(sales.result, sales.graphline); });
                        });
                        renderPanel('linechart-test2', function () {
                            draw('linechart-test2', units.result, function () { return window.chartUnit(units.result, units.graphUnit); });
                        });
                        showStatus(failures ? 'Some report sections could not display. Apply filters to retry.'
                            : response.count ? 'Showing ' + response.count + ' reporting periods · ' + filters.strDate + ' to ' + filters.endDate
                            : 'No records match these filters. Try another date range or location.', failures > 0);
                    })
                    .fail(function (xhr) {
                        var errors = xhr.responseJSON && xhr.responseJSON.errors;
                        var message = errors ? Object.values(errors)[0][0] : 'Could not load the report. Apply filters to retry.';
                        panels.forEach(function (panel) { panelMessage(panel, 'Report unavailable.'); });
                        showStatus(message, true);
                    })
                    .always(function () {
                        busy = false;
                        button.prop('disabled', false).text('Apply filters');
                        form.removeAttr('aria-busy');
                    });
        }

        form.on('submit', function (event) { event.preventDefault(); loadReport(); });
        form.on('keydown', '.multiselect-search', function (event) { if (event.key === 'Enter') event.preventDefault(); });
        $('#print_data').on('click', function (event) {
            event.preventDefault();
            if (busy) return;
            try {
                var filters = readFilters();
                var path = ['strDate','endDate','sortBy','sortBy1','location','sale','dis','adj','rec'].map(function (key) { return encodeURIComponent(filters[key]); });
                window.location.assign(base + '/reportingsections/printReportData/' + path.join('/'));
            } catch (error) { showStatus(error.message, true); }
        });
        loadReport();
    });
}(jQuery));
