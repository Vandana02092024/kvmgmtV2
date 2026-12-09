<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex,nofollow"><meta name="referrer" content="no-referrer">
<title>@yield('title', 'Claim Form') · ZIPS</title>
@foreach(['bootstrap.min', 'font-awesome.min', 'typography', 'layout', 'custom', 'responsive', 'kv-redesign'] as $stylesheet)
<link rel="stylesheet" href="{{ asset('css/'.$stylesheet.'.css') }}?v={{ filemtime(base_path('css/'.$stylesheet.'.css')) }}">
@endforeach
@include('reimbursements.claim-card-styles')
<style>
@font-face {
    font-family: 'Open Sans';
    src: url('{{ asset('fonts/open-sans.ttf') }}') format('truetype');
    font-style: normal;
    font-weight: 400;
    font-display: swap;
}

.kv-public-claim .kv-claims-hero h3.heading {
    flex-wrap: wrap;
    overflow: visible;
}

.kv-public-claim .kv-claims-hero :is(.kv-claim-page-title, .kv-public-claim-store) {
    min-width: 0;
    max-width: 100%;
    overflow-wrap: anywhere;
}

.kv-public-claim .kv-public-claim-store {
    align-self: center;
    color: #e3eef8;
    font-size: var(--kv-text-caption);
    font-weight: 600;
    text-align: end;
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
.kv-public-claim .main-content:has(.kv-claim-result) { padding: 0; }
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
