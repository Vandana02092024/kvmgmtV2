<style>
    #ui-datepicker-div.kv-claim-calendar {
        box-sizing: border-box;
        width: min(320px, calc(100vw - 24px));
        padding: 10px;
        border: 1px solid #d4dfeb;
        border-radius: 12px;
        background: #fff;
        color: #18314f;
        font-family: inherit;
        box-shadow: 0 8px 24px rgba(14, 32, 55, .18);
    }

    .kv-claim-calendar .ui-datepicker-header {
        padding: 5px 38px;
        border: 0;
        border-radius: 8px;
        background: #193d66;
        color: #fff;
    }

    .kv-claim-calendar .ui-datepicker-title { margin: 0; line-height: 30px; }
    .kv-claim-calendar .ui-datepicker-title span { font-size: var(--kv-text-body, 15px); }

    .kv-claim-calendar :is(.ui-datepicker-prev, .ui-datepicker-next) {
        top: 5px;
        display: grid;
        width: 30px;
        height: 30px;
        place-items: center;
        border: 0;
        border-radius: 6px;
        background: transparent;
        color: #fff;
        cursor: pointer;
    }

    .kv-claim-calendar .ui-datepicker-prev { left: 5px; }
    .kv-claim-calendar .ui-datepicker-next { right: 5px; }
    .kv-claim-calendar :is(.ui-datepicker-prev, .ui-datepicker-next):hover { background: #31567e; }
    .kv-claim-calendar .ui-datepicker-header .ui-icon { display: none; }

    .kv-claim-calendar :is(.ui-datepicker-prev, .ui-datepicker-next)::before {
        width: 8px;
        height: 8px;
        border-right: 2px solid currentColor;
        border-bottom: 2px solid currentColor;
        content: '';
    }

    .kv-claim-calendar .ui-datepicker-prev::before { transform: rotate(135deg); }
    .kv-claim-calendar .ui-datepicker-next::before { transform: rotate(-45deg); }
    .kv-claim-calendar .ui-datepicker-calendar { table-layout: fixed; margin: 6px 0 0; }
    .kv-claim-calendar .ui-datepicker-calendar th { padding: 6px 0; }
    .kv-claim-calendar .ui-datepicker-calendar th span { color: #536980; font-size: var(--kv-text-caption, 12px); }
    .kv-claim-calendar .ui-datepicker-calendar td { padding: 2px; }

    .kv-claim-calendar .ui-datepicker-calendar td a {
        padding: 0;
        border: 1px solid transparent;
        border-radius: 6px;
        background: #f3f6fa;
        color: #18314f;
        font-size: var(--kv-text-body, 14px);
        line-height: 32px;
        text-align: center;
    }

    .kv-claim-calendar .ui-datepicker-calendar .ui-datepicker-today a { border-color: #6c92b8; }
    .kv-claim-calendar .ui-datepicker-calendar .ui-datepicker-current-day a { background: #193d66; color: #fff; }
    .kv-claim-calendar .ui-datepicker-calendar td a:hover,
    .kv-claim-calendar .ui-datepicker-calendar td a:focus-visible,
    .kv-claim-calendar .ui-datepicker-calendar .ui-datepicker-days-cell-over a { border-color: #193d66; }
</style>
<script>
    $(function () {
        $.datepicker.setDefaults({
            dateFormat: 'mm/dd/yy',
            showAnim: '',
            beforeShow: function (input, calendar) {
                calendar.dpDiv.addClass('kv-claim-calendar');
            },
            onClose: function (dateText, calendar) {
                calendar.dpDiv.removeClass('kv-claim-calendar');
            }
        });
        $('.datepicker').datepicker();
    });
</script>
