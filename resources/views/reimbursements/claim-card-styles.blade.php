<style>
    .kv-claim-card-form .claim-equal-height {
        display: flex;
        flex-wrap: wrap;
        align-items: stretch;
    }

    .kv-claim-card-form .claim-column {
        display: flex;
        margin-bottom: 15px;
    }

    .kv-claim-card-form .claim-card {
        width: 100%;
        height: 100%;
        background-color: #fff;
        border-radius: 10px;
        display: flex;
        flex-direction: column;
    }

    .kv-claim-card-form .claim-card>div:last-child {
        flex: 1;
    }

    .kv-claim-card-form .kv-claim-details-grid,
    .kv-claim-card-form .kv-claim-office-grid,
    .kv-claim-card-form .kv-claim-office-bottom {
        display: grid;
        gap: 14px 16px;
        align-items: start;
    }

    .kv-claim-card-form .kv-claim-details-grid,
    .kv-claim-card-form .kv-claim-office-bottom {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .kv-claim-card-form .kv-claim-office-grid {
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 172px), 1fr));
        margin-bottom: 14px;
    }

    .kv-claim-card-form .kv-claim-grid-field {
        min-width: 0;
    }

    .kv-claim-card-form .kv-claim-grid-wide {
        grid-column: 1 / -1;
    }

    .kv-claim-card-form .kv-claim-grid-field .form-group {
        margin: 0;
    }

    .kv-claim-card-form .kv-claim-grid-field>label,
    .kv-claim-card-form .kv-claim-grid-field .form-group>label {
        display: block;
        margin: 0 0 6px;
        line-height: 1.4;
    }

    .kv-claim-card-form .kv-claim-grid-field .form-control {
        min-height: 36px;
    }

    .kv-claim-card-form .form-control[aria-invalid="true"] {
        border-color: #b42318;
    }

    .kv-claim-card-form .kv-claim-grid-field textarea.form-control {
        min-height: 48px;
    }

    .kv-claim-card-form .kv-claim-grid-field .kv-claim-options {
        display: flex !important;
        flex-wrap: wrap;
        align-items: flex-start;
        align-content: center;
        gap: 8px 12px;
        min-height: 36px;
    }

    .kv-claim-card-form .kv-claim-grid-field .kv-claim-options-paired {
        display: grid !important;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 108px), 1fr));
    }

    .kv-claim-card-form .kv-claim-options .radio-inline {
        display: inline-flex;
        align-items: baseline;
        gap: 6px;
        margin: 0;
        padding: 0;
        line-height: 1.35;
    }

    .kv-claim-card-form .kv-claim-options input[type="radio"] {
        position: static;
        flex: 0 0 auto;
        align-self: center;
        margin: 0;
    }

    .kv-claim-card-form .kv-claim-office-payments {
        display: contents;
    }

    .kv-claim-card-form .kv-claim-office-payments>.row {
        grid-column: 1 / -1;
    }

    @media (max-width: 540px) {

        .kv-claim-card-form .kv-claim-details-grid,
        .kv-claim-card-form .kv-claim-office-bottom {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    .kv-claim-card-form .claim-card-heading {
        padding: 5px 9px;
        border-radius: 10px 10px 0 0;
        color: #fff;
        background: linear-gradient(100deg, #0c2b50, #174a7d);
    }

    .kv-claim-card-form .claim-card-heading h4 {
        margin: 5px 0;
        color: inherit;
    }

    .kv-claim-card-form .claim-card-body {
        min-width: 0;
        padding: 10px;
        border-radius: 0 0 10px 10px;
        background: #fff;
    }

    .kv-claim-card-form .claim-items-heading,
    .kv-claim-card-form .claim-items-tools,
    .kv-claim-card-form .claim-items-total {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px 10px;
    }

    .kv-claim-card-form .claim-items-heading {
        justify-content: space-between;
    }

    .kv-claim-card-form .claim-items-total label {
        margin: 0;
        color: inherit;
    }

    .kv-claim-card-form .claim-items-total .form-control {
        width: 96px;
        min-height: 28px;
    }

    .kv-claim-card-form .claim-items-scroll {
        max-height: 200px;
        overflow: auto;
    }

    .kv-claim-card-form .claim-items-scroll table {
        margin: 0;
    }

    .kv-claim-card-form .claim-items-scroll .form-control {
        min-width: 75px;
    }

    .kv-claim-card-form .claim-items-scroll input[type="date"] {
        min-width: 122px;
    }

    .kv-claim-card-form .claim-terms-box {
        margin-bottom: 10px;
        padding: 10px;
        border: 1px solid #e1e8f1;
        border-radius: 8px;
        background: #f8fafc;
    }

    .kv-claim-card-form .claim-terms-box> :last-child {
        margin-bottom: 0;
    }

    .kv-claim-card-form .claim-right-column {
        margin-bottom: 15px;
        min-width: 0;
    }

    .kv-claim-card-form .claim-right-column .claim-card {
        height: auto;
    }

    .kv-claim-card-form .claim-items-card {
        margin-bottom: 15px;
    }

    @media screen {
        .kv-claim-card-form .claim-right-column .claim-items-card {
            max-height: 260px;
            height: 260px;
            overflow: hidden;
        }

        .kv-claim-card-form .claim-items-card > .claim-card-body {
            display: flex;
            flex-direction: column;
            min-height: 0;
        }

        .kv-claim-card-form .claim-items-scroll thead th {
            font-size: 0.75em;
            white-space: nowrap;
            overflow-wrap: anywhere;
        }

        .kv-claim-card-form .claim-items-scroll td:last-child ul {
            padding: 0;
            margin: 0;
        }
    }

    .kv-claim-card-form .claim-acknowledgment {
        display: flex;
        gap: 7px;
        align-items: baseline;
        font-weight: normal;
    }

    .kv-claim-card-form .claim-acknowledgment input {
        flex: 0 0 auto;
    }

    .kv-claim-card-form .kv-claim-grid-field.form-group {
        margin: 0;
    }

    .kv-claim-card-form .claim-approval {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        align-items: center;
        gap: 6px 10px;
        margin: 0 auto 8px;
    }

    .kv-claim-card-form .claim-approval label {
        margin: 0;
    }

    .kv-claim-card-form .claim-approval .form-control {
        width: 150px;
    }

    @media (max-width: 991px) {
        .kv-claim-card-form .claim-equal-height>[class*="col-md-"] {
            width: 100%;
        }
    }
</style>
