@php
    $captcha= \Modules\Main\Models\Setting::query()->firstWhere('key','captcha_google_v2');
          if($captcha && $captcha->stance =='on' && $captcha->value){
              $stance=$captcha->stance;
              $siteKet=$captcha->value['site_key'];
              $siteSecret=$captcha->value['secret_key'];
          }

@endphp

@if($captcha->stance  =='on')
    <div {!! $attributes->merge(['class' => 'g-recaptcha']) !!} data-sitekey="{{$siteKet}}"></div>
    <x-main::input-error :messages="$errors->get('g-recaptcha-response')" class="mt-2"/>

@endif
@push('footerScripts')
    <script src="https://www.google.com/recaptcha/api.js?hl=fa" async defer></script>
@endpush

