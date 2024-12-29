<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'fa' ? 'rtl' : 'ltr'}}">
<head>
    <!--Sina Zangiband 09126037279 -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" sizes="16x16" href="/uploads/favicon/favicon-16x16.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/uploads/favicon/favicon-32x32.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/uploads/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="192x192" href="/uploads/favicon/android-chrome-192x192.png">
    <link rel="icon" type="image/png" href="/uploads/favicon/favicon.png">
    <link rel="icon" href="/uploads/favicon/favicon.ico">
    <link rel="alternate" hreflang="fa" href="https://barsasoft.com" />
    {!! $seo ?? "<title>".__(config('app.name'))."</title>" !!}
    @stack('seo')

    @if(env('APP_ENV') === 'production')

    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-KBSCMZSEJX"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'G-KBSCMZSEJX');
    </script>
    @endif

    @vite(['resources/js/app.js', 'resources/css/app.css','resources/font/font.css'])
    <link rel="stylesheet" href="/assets/css/style.css">
    @stack('headerScripts')
</head>
<body x-data="{sidebar:false ,togglesSidebar() { this.sidebar = !this.sidebar }}" @resize.window="sidebar = false" :class="sidebar ? 'overflow-hidden' : ''" id="site-body" class="font-vazir relative bg-white  overflow-x-hidden min-h-svh">
<x-show-errors/>
<x-loader.circle />
@include('layouts.client.partials.header')
    {{$slot ?? ''}}
@include('layouts.client.partials.footer')
@if(session()->has('reply'))
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Swal.fire({
            toast: true,
            position: 'center-center',
            showConfirmButton: false,
            title: '{{session()->get('reply')['title'] ?? ''}}',
            text: '{{session()->get('reply')['message'] ?? ''}}',
            icon: '{{session()->get('reply')['type'] ?? 'success'}}',
            timer: 2000,
        });
    </script>

@endif
@can('admin')
    <x-main::admin-navbar :editAddressPage="$editAddressPage ?? null"/>
@endcan
<div x-bind:aria-expanded="sidebar" :class="sidebar ? 'block overflow-hidden' : 'hidden'" @click="sidebar=false" class="z-40 absolute w-full h-full bg-gray-600/50 backdrop-blur-2xl inset-0 xl:hidden overflow-hidden pointer-events-none"></div>
@stack('footerScripts')
<script src="{{asset('assets/js/javascript.js')}}"></script>
<script type="text/javascript">
    !function(){var i="5SPxYp",a=window,d=document;function g(){var g=d.createElement("script"),s="https://www.goftino.com/widget/"+i,l=localStorage.getItem("goftino_"+i);g.async=!0,g.src=l?s+"?o="+l:s;d.getElementsByTagName("head")[0].appendChild(g);}"complete"===d.readyState?g():a.attachEvent?a.attachEvent("onload",g):a.addEventListener("load",g,!1);}();
</script>
</body>
</html>
