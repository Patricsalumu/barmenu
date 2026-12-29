@php
    $company = $company ?? null;
    $companyName = $company?->name ?? 'BarMenu';
    $companyThemeColor = $company?->theme_color ?? '#c83b32';
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="{{ $companyThemeColor }}">
    <title>@yield('title', $companyName) — Menu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--accent:{{ $companyThemeColor }};--ink:#f8f5f0;--muted:#a5a09c;--surface:#171615;--line:rgba(255,255,255,.1);--serif:'Playfair Display',Georgia,serif;--sans:'DM Sans',Arial,sans-serif}
        *{box-sizing:border-box}html{scroll-behavior:smooth}body{margin:0;background:#111;color:var(--ink);font-family:var(--sans);font-size:15px;line-height:1.55}a{color:inherit;text-decoration:none}button,input,select,textarea{font:inherit}button{cursor:pointer}.shell{width:min(1160px,calc(100% - 48px));margin:auto}.topbar{height:78px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--line)}.brand{display:flex;align-items:center;gap:12px;font-weight:700;letter-spacing:.02em}.brand-mark{width:38px;height:38px;border-radius:50%;display:grid;place-items:center;background:var(--accent);font-family:var(--serif);font-size:20px}.brand-logo{width:42px;height:42px;object-fit:cover;border-radius:50%}.top-actions{display:flex;align-items:center;gap:18px}.subtle-link{color:var(--muted);font-size:13px}.button{display:inline-flex;align-items:center;justify-content:center;gap:8px;border:0;border-radius:7px;padding:11px 17px;background:var(--accent);color:white;font-weight:700;font-size:13px;transition:transform .18s,filter .18s}.button:hover{filter:brightness(1.12);transform:translateY(-1px)}.button-outline{background:transparent;border:1px solid var(--line);color:var(--ink)}.button-small{padding:8px 12px}.hero{position:relative;overflow:hidden;margin:28px 0 35px;padding:64px 58px;border:1px solid var(--line);border-radius:14px;background:radial-gradient(ellipse at 85% 10%,color-mix(in srgb,var(--accent) 35%,transparent),transparent 42%),linear-gradient(120deg,#1c1a19,#151413 72%)}.hero:after{content:"";position:absolute;width:260px;height:260px;right:10%;top:-135px;border:1px solid rgba(255,255,255,.12);border-radius:50%;box-shadow:0 0 0 30px rgba(255,255,255,.025),0 0 0 60px rgba(255,255,255,.018)}.eyebrow{color:var(--accent);font-weight:700;font-size:11px;letter-spacing:.18em;text-transform:uppercase}.hero h1{position:relative;z-index:1;max-width:700px;margin:12px 0 9px;font:600 clamp(38px,6vw,68px)/1.1 var(--serif);letter-spacing:-.035em}.hero p{position:relative;z-index:1;color:#c0bbb5;margin:0}.hero-meta{position:relative;z-index:1;display:flex;gap:20px;flex-wrap:wrap;margin-top:26px;color:#d3cec8;font-size:13px}.hero-meta span{display:flex;align-items:center;gap:7px}.section-heading{display:flex;justify-content:space-between;align-items:end;gap:18px;margin:28px 0 16px}.section-heading h2{font:600 27px var(--serif);margin:0}.section-heading p{margin:4px 0 0;color:var(--muted);font-size:13px}.filters{display:flex;align-items:center;gap:9px;flex-wrap:wrap;margin:0 0 16px}.chip{white-space:nowrap;padding:8px 14px;border:1px solid var(--line);border-radius:30px;color:#c4bfba;font-size:12px;transition:.2s}.chip:hover,.chip.active{background:var(--accent);border-color:var(--accent);color:white}.search-form{display:flex;gap:8px;margin:0 0 30px}.field,.select,.textarea{width:100%;padding:11px 13px;border-radius:7px;border:1px solid var(--line);outline:none;background:#111;color:var(--ink)}.field:focus,.select:focus,.textarea:focus{border-color:var(--accent)}.search-form .field{max-width:340px}.product-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}.product-card{position:relative;display:flex;flex-direction:column;min-height:156px;padding:21px;background:linear-gradient(145deg,#1c1a19,#171615);border:1px solid var(--line);border-radius:10px;transition:transform .2s,border-color .2s}.product-card:hover{transform:translateY(-3px);border-color:color-mix(in srgb,var(--accent) 55%,transparent)}.product-top{display:flex;justify-content:space-between;align-items:start;gap:12px}.product-card h3{font:600 19px var(--serif);margin:0}.product-card p{font-size:13px;color:var(--muted);margin:9px 0 18px}.category-label{font-size:10px;text-transform:uppercase;letter-spacing:.12em;color:var(--accent);font-weight:700}.price{white-space:nowrap;color:#f4d4ae;font-weight:700;font-size:14px}.empty{grid-column:1/-1;padding:50px 20px;text-align:center;border:1px dashed var(--line);border-radius:10px;color:var(--muted)}.footer{margin-top:65px;padding:24px 0;border-top:1px solid var(--line);display:flex;justify-content:space-between;color:var(--muted);font-size:12px}.footer a:hover{color:var(--ink)}
        .section-heading{align-items:center}.heading-actions{display:flex;align-items:center;gap:12px;flex-wrap:wrap;justify-content:flex-end}.product-grid.is-list{grid-template-columns:1fr;gap:0}.product-grid.is-list .product-card{display:grid;grid-template-columns:minmax(0,1fr) auto;align-items:center;min-height:0;padding:15px 18px;border:0;border-bottom:1px solid var(--line);border-radius:0;background:transparent}.product-grid.is-list .product-card:first-child{border-top:1px solid var(--line)}.product-grid.is-list .product-card:hover{transform:none;background:rgba(255,255,255,.035)}.product-grid.is-list .product-top{grid-column:1/-1;align-items:center}.product-grid.is-list .product-card p{grid-column:1/-1;margin:4px 0 0}.product-grid.is-list .empty{grid-column:1/-1}.product-category-heading{grid-column:1/-1;margin:18px 0 0;padding:14px 18px 7px;border-bottom:1px solid var(--line);font:600 19px var(--serif)}.product-category-heading:first-child{margin-top:0}
        .admin-wrap{padding:34px 0 65px}.admin-title{display:flex;justify-content:space-between;align-items:center;gap:20px;margin-bottom:25px}.admin-title h1{margin:2px 0;font:600 34px var(--serif)}.admin-title p{margin:0;color:var(--muted);font-size:13px}.admin-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;align-items:start}.panel{padding:22px;background:#191817;border:1px solid var(--line);border-radius:10px}.panel-wide{grid-column:1/-1}.panel h2{font:600 21px var(--serif);margin:0 0 5px}.panel-intro{margin:0 0 18px;color:var(--muted);font-size:12px}.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:13px}.form-group{display:flex;flex-direction:column;gap:6px}.form-group.full{grid-column:1/-1}.form-group label{font-size:11px;font-weight:700;color:#d1ccc5}.form-group small{color:var(--muted);font-size:10px}.textarea{min-height:76px;resize:vertical}.form-actions{margin-top:15px}.admin-list{display:flex;flex-direction:column;gap:9px}.list-row{display:grid;grid-template-columns:1fr auto;gap:12px;align-items:center;padding:12px;border:1px solid var(--line);border-radius:8px}.row-title{font-weight:600;font-size:13px}.row-meta{color:var(--muted);font-size:11px}.inline-edit{display:flex;align-items:center;gap:8px}.inline-edit .field{min-width:100px;padding:8px 10px;font-size:12px}.danger{color:#f08f87;background:transparent;border:1px solid rgba(240,143,135,.3)}.danger:hover{background:rgba(240,143,135,.1)}.flash{margin-bottom:16px;padding:12px 15px;border:1px solid rgba(82,180,130,.35);border-radius:7px;background:rgba(82,180,130,.08);color:#9ce0b5;font-size:13px}.errors{margin:12px 0;padding:11px 14px;border:1px solid rgba(240,143,135,.35);border-radius:7px;color:#f3a39c;font-size:12px}.category-admin{padding:12px 0;border-bottom:1px solid var(--line)}.category-admin:last-child{border-bottom:0}.category-admin-child{padding-left:23px}.inline-product{display:grid;grid-template-columns:1.3fr 1.3fr .7fr auto;gap:8px;align-items:center}.product-description{grid-column:1/-1;min-height:58px}.login-card{width:min(430px,100%);margin:72px auto;padding:32px;background:#191817;border:1px solid var(--line);border-radius:13px}.login-card h1{font:600 31px var(--serif);margin:5px 0}.login-card p{color:var(--muted);font-size:13px;margin:0 0 24px}.login-card .field{margin-bottom:12px}
        .category-image-field{display:flex;flex-direction:column;gap:4px;min-width:130px;color:var(--muted);font-size:10px}.category-image-field .field{width:100%;padding:6px;font-size:10px}
        @media(max-width:800px){.product-grid:not(.is-list){grid-template-columns:repeat(2,minmax(0,1fr))}.admin-grid{grid-template-columns:1fr}.panel-wide{grid-column:auto}.hero{padding:48px 32px}.inline-product{grid-template-columns:1fr 1fr}.inline-product>*{min-width:0}.inline-product .field{width:100%}}@media(max-width:540px){.shell{width:min(100% - 28px,1160px)}.topbar{height:66px}.hero{margin:18px 0 28px;padding:39px 24px}.hero h1{font-size:43px}.product-grid:not(.is-list){grid-template-columns:1fr}.product-grid:not(.is-list) .product-card{min-height:130px}.product-grid.is-list .product-card{padding:13px 8px}.top-actions{gap:9px}.subtle-link{font-size:11px}.button{padding:10px 13px}.section-heading h2{font-size:24px}.admin-title{align-items:flex-start;flex-direction:column}.form-grid{grid-template-columns:1fr}.form-group.full{grid-column:auto}.list-row{grid-template-columns:1fr}.inline-edit{width:100%}.footer{gap:12px;flex-direction:column}}
    </style>
    <style>
        .product-category-heading{color:var(--accent)}
        .product-grid.is-list .product-card{padding-top:9px;padding-bottom:9px}
        .product-grid.is-list .product-card h3{font-size:17px;line-height:1.25}
        .product-grid.is-list .product-card p{margin-top:2px}
        .product-actions{display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap}
        .product-modal{width:min(560px,calc(100% - 32px));max-height:calc(100% - 32px);padding:24px;border:1px solid var(--line);border-radius:12px;background:#191817;color:var(--ink)}
        .product-modal::backdrop{background:rgba(0,0,0,.72);backdrop-filter:blur(3px)}
        .product-modal-header{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;margin-bottom:20px}
        .product-modal-header h2{margin:0;font:600 23px var(--serif)}
        .product-modal-header p{margin:4px 0 0;color:var(--muted);font-size:12px}
        .product-modal-actions{display:flex;justify-content:flex-end;gap:9px;margin-top:18px}
        .product-modal button:disabled{opacity:.6;cursor:wait}
        .sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
        .product-search{max-width:480px;margin-bottom:4px}
        .product-search-status{min-height:18px;margin:0 0 8px}
        .product-row-hidden{display:none}
        @media(max-width:540px){.product-actions{align-items:stretch;flex-direction:column}.product-modal{padding:18px}.product-modal-actions{flex-direction:column-reverse}.product-modal-actions .button{width:100%}}
    </style>
    <style>
        .grid-menu-intro{display:flex;align-items:center;gap:28px;margin:34px 0 42px;padding:36px;border:1px solid var(--line);border-radius:16px;background:radial-gradient(ellipse at 90% 0,color-mix(in srgb,var(--accent) 24%,transparent),transparent 52%),linear-gradient(135deg,#1c1a19,#151413)}
        .grid-menu-logo,.grid-menu-logo-placeholder{width:128px;height:128px;flex:0 0 128px;border-radius:18px;object-fit:cover}
        .grid-menu-logo-placeholder{display:grid;place-items:center;background:var(--accent);font:600 56px var(--serif);color:white}
        .grid-menu-intro h1{margin:5px 0 6px;font:600 clamp(32px,5vw,52px)/1.1 var(--serif);letter-spacing:-.03em}
        .grid-menu-intro p{margin:0;color:#c0bbb5}
        .grid-menu-meta{display:flex;gap:10px 22px;flex-wrap:wrap;margin-top:17px;color:#d3cec8;font-size:13px}
        .grid-whatsapp-cta{display:flex;align-items:center;gap:15px;flex-wrap:wrap;margin-top:22px;padding:15px 17px;border:1px solid color-mix(in srgb,var(--accent) 45%,transparent);border-radius:10px;background:color-mix(in srgb,var(--accent) 12%,#171615)}
        .grid-whatsapp-cta p{margin:0;color:#e7e1da;font-size:13px}
        .grid-whatsapp-cta .button{flex:0 0 auto}
        .grid-menu-section{margin-bottom:30px}
        .grid-menu-heading{display:flex;align-items:center;gap:12px;margin:0 0 18px}
        .grid-menu-heading h2{margin:0;font:600 27px var(--serif)}
        .grid-category-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:15px}
        .grid-category-card{display:flex;align-items:center;justify-content:space-between;gap:16px;min-height:145px;padding:18px;border:1px solid var(--line);border-radius:12px;background:linear-gradient(145deg,#1c1a19,#171615);transition:transform .2s,border-color .2s}
        .grid-category-card:hover{transform:translateY(-3px);border-color:color-mix(in srgb,var(--accent) 60%,transparent)}
        .grid-category-card h3{margin:0;font:600 20px var(--serif)}
        .grid-category-card-content{display:flex;flex:1;flex-direction:column;align-items:flex-start;min-width:0}
        .grid-category-description{margin:8px 0 0;color:var(--muted);font-size:12px}
        .grid-category-card .category-arrow{margin-top:auto;padding-top:18px;color:var(--accent);font-size:12px;font-weight:700}
        .grid-category-image{width:88px;height:88px;flex:0 0 88px;border-radius:10px;object-fit:cover}
        .grid-category-image-placeholder{display:grid;place-items:center;background:color-mix(in srgb,var(--accent) 20%,#171615);color:var(--accent);font:600 34px var(--serif)}
        .grid-back-link{display:inline-flex;align-items:center;gap:7px;margin-bottom:15px;color:var(--muted);font-size:12px}
        .grid-back-link:hover{color:var(--ink)}
        .grid-search{margin-bottom:28px}
        .grid-search .field{max-width:520px}
        .grid-product-section .section-heading{margin-top:0}
        .grid-menu-empty{padding:26px;text-align:center;border:1px dashed var(--line);border-radius:10px;color:var(--muted)}
        @media(max-width:800px){.grid-category-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.grid-menu-intro{padding:28px}}
        @media(max-width:540px){.grid-menu-intro{flex-direction:column;align-items:center;gap:18px;margin:20px 0 30px;padding:24px;text-align:center}.grid-menu-intro>div{width:100%}.grid-menu-logo,.grid-menu-logo-placeholder{width:96px;height:96px;flex-basis:96px;border-radius:14px}.grid-menu-logo-placeholder{font-size:44px}.grid-menu-meta{justify-content:center}.grid-whatsapp-cta{flex-direction:column;align-items:center}.grid-category-grid{grid-template-columns:1fr}.grid-category-card{min-height:120px;padding:16px}.grid-category-image{width:76px;height:76px;flex-basis:76px}.grid-menu-heading h2{font-size:24px}.category-image-field{width:100%}}
    </style>
    <style>
        .product-category-group+.product-category-group{margin-top:28px}
        .product-category-banner{position:relative;display:flex;align-items:center;justify-content:center;overflow:hidden;width:min(100%,230px);aspect-ratio:1;margin:18px auto 14px;padding:18px;border:1px solid var(--line);border-radius:14px;background-image:linear-gradient(0deg,rgba(0,0,0,.58),rgba(0,0,0,.2)),var(--category-image,linear-gradient(145deg,color-mix(in srgb,var(--accent) 45%,#191817),#191817));background-position:center;background-size:cover;box-shadow:0 10px 26px rgba(0,0,0,.22);text-align:center}
        .product-category-image-placeholder{position:absolute;inset:0;display:grid;place-items:center;color:rgba(255,255,255,.2);font:600 100px var(--serif)}
        .product-category-heading{position:relative;margin:0;padding:0;border:0;color:#fff;font:600 22px var(--serif);text-shadow:0 2px 8px rgba(0,0,0,.8)}
        .product-category-empty{margin:0;padding:14px}
        .menu-layout-editorial .hero{padding:54px 42px;text-align:center;background:linear-gradient(180deg,color-mix(in srgb,var(--accent) 12%,#171615),#151413);border-radius:2px}
        .menu-layout-editorial .hero h1{margin-left:auto;margin-right:auto}
        .menu-layout-editorial .hero-meta{justify-content:center}
        .menu-layout-editorial .section-heading{border-bottom:1px solid var(--line);padding-bottom:13px}
        .menu-layout-bistro .hero{border-left:5px solid var(--accent);border-radius:4px 14px 14px 4px;padding:42px}
        .menu-layout-bistro .product-grid.is-list .product-card{margin:4px 0;padding:17px 20px;border:1px solid var(--line);border-radius:8px;background:#1b1917}
        .menu-layout-bistro .product-grid.is-list .product-card:first-child{border-top:1px solid var(--line)}
        .menu-layout-minimal .hero{padding:38px 0;border:0;border-bottom:1px solid var(--line);border-radius:0;background:transparent}
        .menu-layout-minimal .hero:after{display:none}
        .menu-layout-minimal .product-grid.is-list .product-card{padding:19px 4px;border-radius:0;background:transparent}
        .menu-layout-minimal .product-card h3{font-family:var(--sans);font-size:16px}
        .menu-layout-market .filters{overflow-x:auto;flex-wrap:nowrap;padding:4px 0 12px}
        .menu-layout-market .chip{border-radius:5px;background:#1c1a19}
        .menu-layout-market .hero{background:linear-gradient(135deg,color-mix(in srgb,var(--accent) 24%,#1c1a19),#151413 68%)}
        .menu-layout-market .product-category-banner{border-radius:5px}
        .menu-layout-cards .product-grid:not(.is-list){grid-template-columns:repeat(2,minmax(0,1fr))}
        .menu-layout-cards .product-grid:not(.is-list) .product-card{min-height:190px;border-radius:16px;background:linear-gradient(155deg,#25211f,#171615)}
        .menu-layout-cards .product-card h3{font-size:21px}
        .menu-layout-elegant .hero{border-color:color-mix(in srgb,var(--accent) 50%,transparent);background:radial-gradient(ellipse at 50% 0,color-mix(in srgb,var(--accent) 23%,transparent),transparent 68%),#171615;text-align:center}
        .menu-layout-elegant .hero h1,.menu-layout-elegant .section-heading h2,.menu-layout-elegant .product-card h3{font-family:var(--serif);letter-spacing:.02em}
        .menu-layout-elegant .hero-meta{justify-content:center}
        .menu-layout-compact .hero{margin:18px 0 22px;padding:30px 34px;border-radius:8px}
        .menu-layout-compact .hero h1{font-size:clamp(32px,5vw,50px)}
        .menu-layout-compact .section-heading{margin:18px 0 10px}
        .menu-layout-compact .product-grid{gap:7px}
        .menu-layout-compact .product-grid.is-list .product-card{padding:11px 13px}
        .menu-layout-modern .hero{border-radius:24px;background:radial-gradient(ellipse at 85% 5%,color-mix(in srgb,var(--accent) 38%,transparent),transparent 45%),linear-gradient(135deg,#201e1d,#141313)}
        .menu-layout-modern .chip{border-radius:9px}
        .menu-layout-modern .product-card{border-radius:16px}
        .menu-layout-modern .product-grid.is-list .product-card{border-radius:0}
        @media(max-width:540px){.product-category-banner{width:100vw;max-width:none;margin:14px 0 14px calc((100% - 100vw)/2);padding:14px;border-radius:0}.product-category-heading{font-size:19px}.menu-layout-cards .product-grid:not(.is-list){grid-template-columns:1fr}}
    </style>
    <style>
        body.menu-theme-classic{--theme-page:#111;--theme-ink:#f8f5f0;--theme-muted:#a5a09c;--theme-line:rgba(255,255,255,.1);--theme-surface:#171615;--theme-hero:linear-gradient(120deg,#1c1a19,#151413)}
        body.menu-theme-category_grid{--theme-page:#0d1914;--theme-ink:#edf7ef;--theme-muted:#a4b7aa;--theme-line:rgba(190,230,200,.14);--theme-surface:#14241b;--theme-hero:radial-gradient(ellipse at 90% 0,color-mix(in srgb,var(--accent) 24%,transparent),transparent 52%),linear-gradient(135deg,#182b20,#101a14)}
        body.menu-theme-editorial{--theme-page:#f1ecdf;--theme-ink:#2b2923;--theme-muted:#756e61;--theme-line:rgba(53,44,29,.16);--theme-surface:#fffdf7;--theme-hero:linear-gradient(135deg,#e8dfcd,#f8f4eb)}
        body.menu-theme-bistro{--theme-page:#291715;--theme-ink:#fff1e7;--theme-muted:#d0aaa0;--theme-line:rgba(255,220,200,.16);--theme-surface:#39221d;--theme-hero:linear-gradient(115deg,#49251f,#291715 72%)}
        body.menu-theme-minimal{--theme-page:#f7f8fa;--theme-ink:#20242b;--theme-muted:#727984;--theme-line:rgba(28,38,52,.13);--theme-surface:#fff;--theme-hero:linear-gradient(135deg,#fff,#f0f2f5)}
        body.menu-theme-market{--theme-page:#e7efdf;--theme-ink:#233126;--theme-muted:#667566;--theme-line:rgba(36,66,41,.17);--theme-surface:#f8fbf3;--theme-hero:linear-gradient(120deg,#d2e3cc,#f2f6e9)}
        body.menu-theme-cards{--theme-page:#101b31;--theme-ink:#f2f5ff;--theme-muted:#a6b5d0;--theme-line:rgba(190,210,255,.16);--theme-surface:#172742;--theme-hero:linear-gradient(135deg,#1d3458,#101b31)}
        body.menu-theme-elegant{--theme-page:#090909;--theme-ink:#f5efe2;--theme-muted:#aaa18f;--theme-line:rgba(225,202,155,.2);--theme-surface:#171512;--theme-hero:radial-gradient(ellipse at 50% 0,rgba(180,145,83,.18),transparent 68%),#12110f}
        body.menu-theme-compact{--theme-page:#e9e3d8;--theme-ink:#302d2a;--theme-muted:#77716a;--theme-line:rgba(61,51,41,.16);--theme-surface:#f8f4ec;--theme-hero:linear-gradient(130deg,#ded5c8,#f4eee4)}
        body.menu-theme-modern{--theme-page:#0a202b;--theme-ink:#e9f6f7;--theme-muted:#9ab7be;--theme-line:rgba(150,220,225,.17);--theme-surface:#102d38;--theme-hero:radial-gradient(ellipse at 85% 5%,color-mix(in srgb,var(--accent) 28%,transparent),transparent 45%),linear-gradient(135deg,#163b48,#091d27)}
        body[class*="menu-theme-"]{background:var(--theme-page);color:var(--theme-ink)}
        body[class*="menu-theme-"] .topbar{border-color:var(--theme-line);background:var(--theme-header,transparent)}
        body[class*="menu-theme-"] .brand{color:var(--theme-ink)}
        body[class*="menu-theme-"] .brand-mark{color:#fff}
        body[class*="menu-theme-"] .hero,body[class*="menu-theme-"] .grid-menu-intro{border-color:var(--theme-line);background:var(--theme-hero)}
        body[class*="menu-theme-"] .hero:after{border-color:var(--theme-line)}
        body[class*="menu-theme-"] .hero p,body[class*="menu-theme-"] .grid-menu-intro p,body[class*="menu-theme-"] .grid-menu-meta{color:var(--theme-muted)}
        body[class*="menu-theme-"] .grid-whatsapp-cta p{color:var(--theme-ink)}
        body[class*="menu-theme-"] .product-card,body[class*="menu-theme-"] .grid-category-card{border-color:var(--theme-line);background:var(--theme-surface);color:var(--theme-ink)}
        body[class*="menu-theme-"] .product-card p,body[class*="menu-theme-"] .section-heading p,body[class*="menu-theme-"] .footer{color:var(--theme-muted)}
        body[class*="menu-theme-"] .field,body[class*="menu-theme-"] .select,body[class*="menu-theme-"] .textarea{border-color:var(--theme-line);background:var(--theme-surface);color:var(--theme-ink)}
        body[class*="menu-theme-"] .chip{border-color:var(--theme-line);background:var(--theme-surface);color:var(--theme-muted)}
        body[class*="menu-theme-"] .chip:hover,body[class*="menu-theme-"] .chip.active{border-color:var(--accent);background:var(--accent);color:#fff}
        body[class*="menu-theme-"] .footer{border-color:var(--theme-line)}
        body[class*="menu-theme-"] .empty{border-color:var(--theme-line);color:var(--theme-muted)}
        body.menu-theme-editorial .topbar{position:relative;justify-content:center;border-bottom:0}
        body.menu-theme-editorial .brand{font-family:var(--serif);letter-spacing:.16em;text-transform:uppercase}
        body.menu-theme-editorial .brand-mark{border-radius:3px}
        body.menu-theme-editorial .top-actions{position:absolute;right:0}
        body.menu-theme-editorial .hero,body.menu-theme-editorial .grid-menu-intro{border-radius:3px}
        body.menu-theme-editorial .hero h1,body.menu-theme-editorial .grid-menu-intro h1{font-family:var(--serif);letter-spacing:.02em}
        body.menu-theme-bistro .topbar{--theme-header:#48231d;padding:0 18px;border-radius:0 0 12px 12px}
        body.menu-theme-bistro .brand{font-weight:700;letter-spacing:.09em;text-transform:uppercase}
        body.menu-theme-bistro .brand-mark{border-radius:7px}
        body.menu-theme-bistro .hero,body.menu-theme-bistro .grid-menu-intro{border-radius:5px 18px 18px 5px}
        body.menu-theme-minimal .topbar{justify-content:center;border-bottom:0}
        body.menu-theme-minimal .brand-mark{display:none}
        body.menu-theme-minimal .brand-logo{border-radius:8px}
        body.menu-theme-minimal .brand{font-weight:500;letter-spacing:.12em}
        body.menu-theme-minimal .hero,body.menu-theme-minimal .grid-menu-intro{box-shadow:none}
        body.menu-theme-market .topbar{--theme-header:#d5e5ce;padding:0 16px}
        body.menu-theme-market .brand{font-weight:700;letter-spacing:.08em;text-transform:uppercase}
        body.menu-theme-market .brand-mark{border-radius:10px}
        body.menu-theme-market .grid-category-card{border-radius:4px}
        body.menu-theme-cards .topbar{--theme-header:#0c1629;padding:0 16px;border-radius:0 0 16px 16px}
        body.menu-theme-cards .brand-mark,body.menu-theme-cards .brand-logo{border-radius:12px}
        body.menu-theme-cards .hero,body.menu-theme-cards .grid-menu-intro{border-radius:24px}
        body.menu-theme-cards .product-card{border-radius:18px}
        body.menu-theme-elegant .topbar{position:relative;justify-content:center;border-bottom:1px solid var(--theme-line)}
        body.menu-theme-elegant .brand{font-family:var(--serif);letter-spacing:.12em}
        body.menu-theme-elegant .brand-mark{border:1px solid var(--theme-line);background:transparent;color:var(--accent)}
        body.menu-theme-elegant .top-actions{position:absolute;right:0}
        body.menu-theme-elegant .hero h1,body.menu-theme-elegant .grid-menu-intro h1{font-family:var(--serif);letter-spacing:.08em}
        body.menu-theme-compact .topbar{height:58px}
        body.menu-theme-compact .brand-mark,body.menu-theme-compact .brand-logo{width:32px;height:32px}
        body.menu-theme-compact .brand{font-size:13px}
        body.menu-theme-compact .hero,body.menu-theme-compact .grid-menu-intro{border-radius:7px}
        body.menu-theme-modern .topbar{--theme-header:#102d38;padding:0 14px;border:1px solid var(--theme-line);border-radius:16px}
        body.menu-theme-modern .brand-mark,body.menu-theme-modern .brand-logo{border-radius:13px}
        body.menu-theme-modern .brand{letter-spacing:.04em}
        body.menu-theme-modern .hero,body.menu-theme-modern .grid-menu-intro{border-radius:26px}
        @media(max-width:540px){body.menu-theme-editorial .topbar,body.menu-theme-elegant .topbar{justify-content:space-between}body.menu-theme-editorial .top-actions,body.menu-theme-elegant .top-actions{position:static}}
    </style>
</head>
<body class="{{ $company?->menu_layout && !request()->routeIs('owner.*') ? 'menu-theme-'.$company->menu_layout : '' }}">
    <div class="shell">
        @if($company?->menu_layout !== 'category_grid' || request()->routeIs('owner.*'))
        <header class="topbar">
            <a class="brand" href="{{ route('menu') }}">
                @if($company?->logo_path)
                    <img class="brand-logo" src="{{ asset('storage/'.$company->logo_path) }}" alt="Logo {{ $company->name }}">
                @else
                    <span class="brand-mark">{{ mb_substr($companyName, 0, 1) }}</span>
                @endif
                <span>{{ $companyName }}</span>
            </a>
            @if(request()->routeIs('owner.*'))
                <nav class="top-actions">
                    <a class="subtle-link" href="{{ route('menu') }}">Voir le menu ↗</a>
                    @if(session('owner_authenticated'))
                        <form method="POST" action="{{ route('owner.logout') }}">@csrf<button class="button button-outline button-small" type="submit">Déconnexion</button></form>
                    @endif
                </nav>
            @elseif($company?->whatsapp_number)
                <a class="subtle-link" href="https://wa.me/{{ $company->whatsapp_number }}?text={{ rawurlencode('Salut '.$company->name.', je suis un client de votre espace et je vous écris concernant : ') }}" target="_blank" rel="noopener noreferrer">Une question ou une réservation ? WhatsApp ↗</a>
            @endif
        </header>
        @endif
        @if($errors->any())
            <div class="errors">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
        @endif
        @yield('content')
        <footer class="footer">
            <span>© {{ date('Y') }} {{ $companyName }} · Fait avec soin par <a href="https://ayanna.top/" target="_blank" rel="noopener noreferrer">Ayanna Erp</a></span>
            @if(!request()->routeIs('owner.*') && $company?->whatsapp_number)
                <a class="subtle-link" href="https://wa.me/{{ $company->whatsapp_number }}?text={{ rawurlencode('Salut '.$company->name.', je suis un client de votre espace et je vous écris concernant : ') }}" target="_blank" rel="noopener noreferrer">Une remarque, une réclamation ou une réservation ? Écrivez-nous sur WhatsApp ↗</a>
            @endif
        </footer>
    </div>
</body>
</html>
