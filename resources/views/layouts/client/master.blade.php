<!doctype html>
<html lang="{{app()->getLocale()}}" dir="{{is_rtl() ? 'rtl': 'ltr' }}">
<head>
    @if(app()->isProduction())
        <script>
            !function (t, e, n) {
                t.yektanetAnalyticsObject = n, t[n] = t[n] || function () {
                    t[n].q.push(arguments)
                }, t[n].q = t[n].q || [];
                var a = new Date, r = a.getFullYear().toString() + "0" + a.getMonth() + "0" + a.getDate() + "0" + a.getHours(),
                    c = e.getElementsByTagName("script")[0], s = e.createElement("script");
                s.id = "ua-script-fDqxzxup"; s.dataset.analyticsobject = n;
                s.async = 1; s.type = "text/javascript";
                s.src = "https://cdn.yektanet.com/rg_woebegone/scripts_v3/fDqxzxup/rg.complete.js?v=" + r, c.parentNode.insertBefore(s, c)
            }(window, document, "yektanet");
        </script>

    <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-YQ4MBM8G1P"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag() {
                dataLayer.push(arguments);
            }
            gtag('js', new Date());
            gtag('config', 'G-YQ4MBM8G1P');
        </script>
    @endif
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5, user-scalable=yes">
    <!-- Favicon اصلی -->
    <link rel="shortcut icon" href="{{url('/uploads/favicon/favicon.ico')}}" type="image/x-icon">
    <!-- Favicon های PNG -->
    <link rel="apple-touch-icon" sizes="16x16" href="{{url('/uploads/favicon/favicon-16x16.png')}}">
    <link rel="apple-touch-icon" sizes="32x32" href="{{url('/uploads/favicon/favicon-32x32.png')}}">
    <meta name="theme-color" content="#ffffff">
    {!!  $seo ?? '<title>'.__(config('app.name')).'</title>' !!}
    @stack('seoScripts')
    <link rel="preload" href="{{ Vite::asset('resources/font/vazir/Vazirmatn-Regular.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ Vite::asset('resources/font/vazir/Vazirmatn-Bold.woff2') }}" as="font" type="font/woff2" crossorigin>
    <style>
        body {
            font-family: 'Vazirmatn', 'sans-serif';
            background-color: #f8fafc;
            margin: 0;
        }
    </style>
    @vite(['resources/css/app.css','resources/css/theme.css', 'resources/js/app.js', 'resources/js/theme.js','resources/js/slider.js'])
    @stack('headerScripts')
    {{--    <link rel="stylesheet" href="{{asset('/assets/css/style.css')}}">--}}
    <link rel="preload" href="{{ asset('/assets/css/style.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <link rel="stylesheet" href="{{ asset('/assets/css/style.css') }}">
</head>
<body x-data="{sidebar:false ,togglesSidebar() { this.sidebar = !this.sidebar }}" @resize.window="sidebar = false" :class="sidebar ? 'overflow-hidden' : ''" id="site-body" class="font-vazir bg-zinc-50 relative overflow-x-hidden min-h-svh ">
@include('layouts.client.partials.header')
{{$slot ?? ''}}
@include('layouts.client.partials.footer')
@can('admin')
    @include('layouts.client.partials.admin-navbar')
@endcan
@stack('footerScripts')
<script src="{{asset('/assets/js/javascript.js')}}" defer></script>

</body>
</html>
