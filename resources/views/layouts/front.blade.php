<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title>@yield('title', $companyProfile->header_title ?? 'Gandes - Konstruksi Terpercaya')</title>
    <meta name="description" content="@yield('meta_description', Str::limit(strip_tags($companyProfile->footer_description ?? 'Perusahaan konstruksi terpercaya...'), 160))">
    <meta name="keywords" content="@yield('meta_keywords', 'konstruksi, bangunan, kontraktor, gandes, indonesia')">
    <meta name="author" content="Gandes">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', $companyProfile->header_title ?? 'Gandes - Konstruksi Terpercaya')">
    <meta property="og:description" content="@yield('meta_description', Str::limit(strip_tags($companyProfile->footer_description ?? 'Perusahaan konstruksi terpercaya...'), 160))">
    <meta property="og:image" content="@yield('meta_image', $companyProfile->header_image ? Storage::url($companyProfile->header_image) : asset('templates/img/logo/logo.png'))">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('title', $companyProfile->header_title ?? 'Gandes - Konstruksi Terpercaya')">
    <meta property="twitter:description" content="@yield('meta_description', Str::limit(strip_tags($companyProfile->footer_description ?? 'Perusahaan konstruksi terpercaya...'), 160))">
    <meta property="twitter:image" content="@yield('meta_image', $companyProfile->header_image ? Storage::url($companyProfile->header_image) : asset('templates/img/logo/logo.png'))">
    
    <link rel="canonical" href="{{ url()->current() }}">

    @include('includes.front.style')
</head>

<body>
    <!--[if lte IE 9]>
        <p class="browserupgrade">Anda menggunakan browser <strong>usang</strong>. Silakan <a href="https://browsehappy.com/">upgrade browser</a> untuk pengalaman dan keamanan lebih baik.</p>
    <![endif]-->

    @include('includes.front.header')

    @yield('content')

    @include('includes.front.footer')

    @include('includes.front.script')
    @stack('scripts')
</body>

</html>
