(function ($) {
    'use strict';

    $(function () {
        var form = $('#report-filters');
        if (!form.length) return;

        var base = form.data('baseUrl');
        var button = $('#submit_alert');
        var status = $('#report-status');
        var printLink = $('#print_data');
        var busy = false;
        var charts = {};
        var appliedFilters;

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

        function filterValues() {
            return {
                strDate:$('#weeklyDatePicker').val().trim(), endDate:$('#weeklyDatePicker1').val().trim(),
                sortBy:$('#sort-by').val(), sortBy1:$('#sort-by1').val(), location:selected('loc'),
                sale:selected('sales'), dis:selected('discount'), adj:selected('adjustment'), rec:selected('receipt')
            };
        }

        function readFilters() {
            var filters = filterValues();
            var startKey = dateKey(filters.strDate), endKey = dateKey(filters.endDate);
            if (!startKey || !endKey) throw new Error('Enter valid start and end dates in MM-DD-YYYY format.');
            if (startKey > endKey) throw new Error('Start Date must be on or before End Date.');
            if (!['0', '1', '2', '3'].includes(filters.sortBy) || !['0', '1', '2'].includes(filters.sortBy1)) {
                throw new Error('Select a Sort By and Data By option.');
            }
            if (filters.location === '0') throw new Error('Select at least one location.');
            return filters;
        }

        function printReady() {
            return !busy && appliedFilters && JSON.stringify(filterValues()) === JSON.stringify(appliedFilters);
        }

        function updatePrintLink() {
            printLink.attr('aria-disabled', printReady() ? 'false' : 'true');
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
            updatePrintLink();
            form.attr('aria-busy', 'true');
            showStatus('Updating report…', false);

            if (!appliedFilters) panels.forEach(function (panel) { panelMessage(panel, 'Loading report data…'); });
            var requestData = Object.assign({_token:form.find('[name="_token"]').val()}, filters);
            $.ajax({url:base + '/viewReportingData', method:'POST', dataType:'json', data:requestData, timeout:45000, global:false})
                    .done(function (response) {
                        if (!response || typeof response.table !== 'string' || !response.charts) {
                            if (!appliedFilters) panels.forEach(function (panel) { panelMessage(panel, 'Report unavailable.'); });
                            showStatus('The report response could not be read. Apply filters to retry.' +
                                (appliedFilters ? ' Previous results are still displayed.' : ''), true);
                            return;
                        }
                        function renderPanel(panel, render) {
                            try { render(); } catch (error) {
                                failures++;
                                panelMessage(panel, 'Could not display this section. Apply filters to retry.');
                            }
                        }
                        renderPanel('report_data', function () {
                            clearPanel('report_data');
                            $('#report_data').html(response.table);
                        });
                        var overview = response.charts.overview, sales = response.charts.sales, units = response.charts.units;
                        var showAmounts = filters.sortBy1 !== '2';
                        var showUnits = filters.sortBy1 !== '1';
                        $('#report-sales-amounts').toggleClass('hidden', !showAmounts);
                        $('#report-sales-units').toggleClass('hidden', !showUnits);
                        $('#report-overview-title').text(showAmounts ? 'Amounts by category and location' : 'Sales units by location');
                        renderPanel('chartdiv', function () {
                            draw('chartdiv', overview.graph_data, function () { return window.chart(overview.graph_data, overview.graphs, showAmounts ? '$' : ''); });
                        });
                        renderPanel('linechart-test1', function () {
                            if (showAmounts) draw('linechart-test1', sales.result, function () { return window.chartline(sales.result, sales.graphline); });
                            else clearPanel('linechart-test1');
                        });
                        renderPanel('linechart-test2', function () {
                            if (showUnits) draw('linechart-test2', units.result, function () { return window.chartUnit(units.result, units.graphUnit); });
                            else clearPanel('linechart-test2');
                        });
                        appliedFilters = filters;
                        var message = failures ? 'Some report sections could not display. Apply filters to retry.'
                            : response.count ? 'Showing ' + response.count + (response.count === 1 ? ' reporting period' : ' reporting periods') + ' · ' + filters.strDate + ' to ' + filters.endDate
                            : 'No records match these filters.';
                        if (JSON.stringify(filterValues()) !== JSON.stringify(filters)) message += ' Apply your changes to update the report.';
                        showStatus(message, failures > 0);
                    })
                    .fail(function (xhr) {
                        var errors = xhr.responseJSON && xhr.responseJSON.errors;
                        var message = errors ? Object.values(errors)[0][0] : 'Could not load the report. Apply filters to retry.';
                        if (!appliedFilters) panels.forEach(function (panel) { panelMessage(panel, 'Report unavailable.'); });
                        showStatus(message + (appliedFilters ? ' Previous results are still displayed.' : ''), true);
                    })
                    .always(function () {
                        busy = false;
                        button.prop('disabled', false).text('Apply filters');
                        form.removeAttr('aria-busy');
                        updatePrintLink();
                    });
        }

        form.on('submit', function (event) { event.preventDefault(); loadReport(); });
        form.on('input change', 'select, #weeklyDatePicker, #weeklyDatePicker1', function () {
            updatePrintLink();
            if (!busy) {
                showStatus(printReady() ? 'Showing results for the applied filters.' : 'Apply filters to update the report and Print / PDF.', false);
            }
        });
        form.on('keydown', '.multiselect-search', function (event) { if (event.key === 'Enter') event.preventDefault(); });
        printLink.on('click', function (event) {
            event.preventDefault();
            if (busy) return;
            if (!printReady()) {
                showStatus('Apply filters before opening Print / PDF.', true);
                return;
            }
            var path = Object.values(appliedFilters).map(encodeURIComponent);
            window.location.assign(base + '/reportingsections/printReportData/' + path.join('/'));
        });
        loadReport();
    });
}(jQuery));
