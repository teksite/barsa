<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'fa' ? 'rtl' : 'ltr'}}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" sizes="16x16" href="/uploads/favicon/favicon-16x16.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/uploads/favicon/favicon-32x32.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/uploads/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="192x192" href="/uploads/favicon/android-chrome-192x192.png">
    <link rel="icon" type="image/png" href="/uploads/favicon/favicon.png">
    <link rel="icon" href="/uploads/favicon/favicon.ico">
    {!! $seo ?? '' !!}
    @stack('seo')
    @vite(['resources/js/app.js', 'resources/css/app.css', 'resources/js/client.js','resources/css/client.css', 'Modules/Main/resources/assets/js/tkicon.js','Modules/Widget/resources/assets/js/client.js','Modules/Main/resources/assets/js/daynightmode.js','resources/font/font.css'])
    @stack('headerScripts')
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
</head>
<body x-data="{sidebar:false ,togglesSidebar() { this.sidebar = !this.sidebar }}" @resize.window="sidebar = false"
      :class="sidebar ? 'overflow-hidden' : ''" id="site-body" class="font-vazir relative bg-white dark:bg-slate-700 bg-gradient-to-bl dark:from-slate-700 dark:to-slate-800 overflow-x-hidden">
<x-show-errors/>
@include('layouts.client.partials.header')
{{--Main content--}}
<div class="">
    {{$slot ?? ''}}
</div>

@include('layouts.client.partials.footer')
@if(session()->has('reply'))
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        import Swal from "sweetalert2";
        Swal.fire({
            toast: true,
            position: 'bottom-start',
            showConfirmButton: false,
            title: '{{session()->get('reply')['title'] ?? ''}}',
            text: '{{session()->get('reply')['message'] ?? ''}}',
            icon: '{{session()->get('reply')['type'] ?? 'success'}}',
            timer: 2000,
        });
    </script>
@endif

@can('admin')
    <x-admin.admin-navbar :editAddressPage="$editAddressPage ?? null"/>
@endcan
<div :class="sidebar ? 'block overflow-hidden' : 'hidden'" @click="sidebar=false" class="z-40 absolute w-full h-full bg-gray-600/50 backdrop-blur-2xl inset-0 xl:hidden overflow-hidden pointer-events-none"></div>
<x-loader.circle />
@stack('footerScripts')
<script src="{{asset('assets/js/javascript.js')}}"></script>
</body>
</html>
