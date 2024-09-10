<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'fa' ? 'rtl' : 'ltr'}}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        @include('main::emails.assets.style')
    </style>
</head>
<body>
<div class="panel">
    <div class="inner-body">
        <div class="logo-box">
            <x-main::logo-application/>
        </div>
        <div class="inner-container">
            {{-- Greeting --}}
            <h2>
                <span class="text-hello"> # @lang('Hello!') </span>
            </h2>

            {{-- Intro Lines --}}
            <p>
                {{__('the below code is your one time password for :to in :site website. the code valid until :time' ,
                    [ 'to'=>__($code->usage) ,'site'=>config('app.name') ,'time'=>$code->expired_at])}};
            </p>
            <span>
                {{$code->code}}
            </span>
            <p>
                {{__('if you have any problem you can have contact with out support crew')}}
            </p>
        </div>
    </div>
</div>
</body>
</html>
