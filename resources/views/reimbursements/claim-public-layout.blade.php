<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex,nofollow"><meta name="referrer" content="no-referrer">
<title>@yield('title', 'Claim Form') · ZIPS</title>
@foreach(['bootstrap.min', 'font-awesome.min', 'typography', 'layout', 'custom', 'responsive', 'kv-redesign'] as $stylesheet)
<link rel="stylesheet" href="{{ asset('css/'.$stylesheet.'.css') }}?v={{ filemtime(base_path('css/'.$stylesheet.'.css')) }}">
@endforeach
@include('reimbursements.claim-card-styles')
<style>
body.kv-public-claim .main-content{float:none;width:100%;padding:0!important;margin:0!important}

body.kv-public-claim {
    --kv-text-body: clamp(14px, calc(13px + .2vw), 16px);
    --kv-text-caption: clamp(13px, calc(12px + .16vw), 14px);
    font-size: var(--kv-text-body);
    line-height: 1.5;
}

.kv-public-claim .kv-claim-form-page {
    padding: clamp(12px, 2vw, 28px) clamp(12px, 2.2vw, 32px) 24px;
}

.kv-public-claim .kv-claim-form-page > .container-fluid {
    max-width: 1500px;
    margin-inline: auto;
}

.kv-public-claim .kv-claims-hero {
    margin-top: 0;
    margin-bottom: 16px;
    padding: 14px 18px;
    text-align: center;
}

.kv-public-claim .kv-claims-hero .kv-claim-page-title {
    margin: 0;
    font-size: clamp(19px, calc(15px + .8vw), 26px);
    line-height: 1.25;
    letter-spacing: .02em;
}

.kv-public-claim .kv-public-claim-store {
    margin: 4px 0 0;
    color: #e3eef8;
    font-size: var(--kv-text-body);
}

.kv-public-claim .claim-card-heading h4 {
    font-size: clamp(15px, calc(14px + .18vw), 17px) !important;
    line-height: 1.35;
}

.kv-public-claim .kv-claim-card-form :is(label, p, button) {
    font-size: var(--kv-text-body);
}

.kv-public-claim .kv-claim-card-form :is(.form-control, .kv-claim-proof-amount) {
    font-size: var(--kv-text-field, var(--kv-text-body));
}

.kv-public-claim .claim-items-scroll th {
    font-size: var(--kv-text-caption);
}

.kv-public-claim .kv-claim-proof-amount {
    max-width: 100%;
    min-height: 32px;
    padding: 4px 8px;
    border: 1px solid #b9c9dc;
    border-radius: 6px;
}

.kv-public-claim #claimSubmitButton {
    min-height: 40px;
    padding-inline: 20px;
}

.kv-public-claim .claim-items-card {
    margin-bottom: 16px;
}

@media (max-width: 767px) {
    .kv-public-claim .kv-claim-form-page > .container-fluid { padding-inline: 8px; }
    .kv-public-claim .kv-claim-form-page .row.claim-equal-height { margin-inline: -8px; }
    .kv-public-claim .kv-claim-form-page .claim-equal-height > [class*="col-md-"] { padding-inline: 8px; }
}

.kv-public-claim .kv-claim-card-form input[readonly]{background:#f8fafc}
.kv-public-claim .kv-claim-card-form .form-control:disabled{background:#f0f4f8;color:#45596e;opacity:1}
.kv-public-claim .claim-store-note{margin:0 0 16px;color:#718198;font-size:var(--kv-text-body, 13px)}
.kv-public-claim .claim-item-action{border:0;cursor:pointer}
.kv-public-claim button:disabled{opacity:.5;cursor:default}
.kv-public-claim #itemLimitMessage:empty{display:none}
.kv-public-claim .claim-item-amount{position:relative}
.kv-public-claim .claim-item-amount input{padding-left:20px!important}
.kv-public-claim .claim-item-amount .dolor{position:absolute;top:10px;left:9px}
.kv-public-claim .errors{padding:12px 16px;margin-bottom:16px;border:1px solid #ebc1bd;border-radius:8px;background:#fff0ef;color:#8b2b25}
.kv-public-claim .kv-claim-result {
    display: grid;
    align-items: center;
    justify-items: center;
    min-height: calc(100vh - 72px);
    min-height: calc(100svh - 72px);
    padding: 44px 16px 24px;
}

.kv-public-claim .kv-claim-result-card {
    width: 100%;
    max-width: 560px;
    padding: clamp(24px, 5vw, 44px);
    border: 1px solid #dce5ef;
    border-radius: 18px;
    background: #fff;
    box-shadow: 0 12px 32px rgba(19, 49, 77, .08);
    text-align: center;
}

.kv-public-claim .kv-claim-result-icon {
    display: grid;
    width: 58px;
    height: 58px;
    margin: 0 auto 18px;
    place-items: center;
    border-radius: 50%;
    background: #fdf3df;
    color: #835419;
    font: 700 28px/1 Arial, sans-serif;
}

.kv-public-claim .kv-claim-result-success .kv-claim-result-icon {
    background: #e4f5ed;
    color: #116246;
}

.kv-public-claim .kv-claim-result-card h1 {
    margin: 0 0 12px;
    color: #18314f;
    font-size: clamp(22px, 4vw, 30px);
    font-weight: 700;
    line-height: 1.25;
}

.kv-public-claim .kv-claim-result-card p {
    max-width: 42ch;
    margin: 0 auto;
    color: #405873;
    font-size: var(--kv-text-body);
    line-height: 1.6;
}

.kv-public-claim footer{text-align:center;font-size:var(--kv-text-body, 13px);color:#718198;padding:0 16px 24px}
.kv-public-claim [hidden]{display:none!important}
</style></head>
<body class="kv-app-body kv-section-reimbursement kv-module-screen kv-public-claim"><main class="main-content">@yield('content')</main><footer>Your information is shared with the store to review your claim.</footer></body></html>
