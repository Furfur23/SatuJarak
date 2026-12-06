@php
    $seoTitle = $title ?? 'SatuJarak — Portal Layanan Digital Desa Jarak, Plosoklaten, Kediri';
    $seoDescription = $description ?? 'Portal resmi layanan digital, informasi publik, pengajuan KKN dan riset, katalog UMKM, serta wisata Sumber Ubalan Desa Jarak, Kecamatan Plosoklaten, Kabupaten Kediri.';
    $seoKeywords = $keywords ?? 'SatuJarak, Desa Jarak, Desa Jarak Plosoklaten, Desa Jarak Kediri, Layanan Digital Desa Jarak, Pengajuan KKN Desa Jarak, UMKM Desa Jarak, Wisata Sumber Ubalan';
    $seoCanonical = $canonical ?? url()->current();
    $seoOgType = $ogType ?? 'website';
    $seoOgImage = $ogImage ?? asset('images/logo.png');
    $seoRobots = $robots ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
    $seoJsonLdList = $jsonLd ?? [];
    $googleVerification = config('services.google.site_verification');
    $bingVerification = config('services.bing.site_verification');
@endphp

<meta name="description" content="{{ $seoDescription }}">
<meta name="keywords" content="{{ $seoKeywords }}">
<meta name="author" content="Pemerintah Desa Jarak, Kecamatan Plosoklaten, Kabupaten Kediri">
<meta name="robots" content="{{ $seoRobots }}">
<meta name="theme-color" content="#0B3828">
<link rel="canonical" href="{{ $seoCanonical }}">

@if (filled($googleVerification))
<meta name="google-site-verification" content="{{ $googleVerification }}">
@endif
@if (filled($bingVerification))
<meta name="msvalidate.01" content="{{ $bingVerification }}">
@endif

{{-- Open Graph / Facebook / WhatsApp --}}
<meta property="og:locale" content="id_ID">
<meta property="og:type" content="{{ $seoOgType }}">
<meta property="og:site_name" content="SatuJarak — Desa Jarak">
<meta property="og:title" content="{{ $seoTitle }}">
<meta property="og:description" content="{{ $seoDescription }}">
<meta property="og:url" content="{{ $seoCanonical }}">
<meta property="og:image" content="{{ $seoOgImage }}">

{{-- Twitter / X Card --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seoTitle }}">
<meta name="twitter:description" content="{{ $seoDescription }}">
<meta name="twitter:image" content="{{ $seoOgImage }}">

@foreach ($seoJsonLdList as $schema)
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endforeach
