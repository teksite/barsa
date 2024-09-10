<x-main::admin-layout>
    @section('title' , __('captcha'))
    @section('header-description' , __("in this window you can see all :title", ['title'=>__('captcha')]))

    @section('hero-start')
        <x-main::link-header title="google v2" href="{{url()->current()}}?captcha_type=google_v2"/>
        <x-main::link-header title="local" href="{{url()->current()}}?captcha_type=local"/>
    @endsection
    @section('hero-end')
        <x-main::search/>
    @endsection

    <div>
        @includeWhen(request()->get('captcha_type') =='google_v2', 'captcha::pages.admin.type.google_v2')

        @includeWhen(request()->get('captcha_type') =='local', 'captcha::pages.admin.type.local')
    </div>
    <x-main::box class="mt-12">
        <p>
            {{__(' you can use below code to use recaptcha as you active in this captcha setting page')}}.
        </p>
        <p>
            <strong>{{__('to implement recaptcha in forms')}}</strong>
        </p>
        <code dir="ltr" class=" mb-3 block p-3 bg-gray-50 dark:bg-slate-700 text-gray-700 dark:text-gray-200"><span><</span><span>x-captcha::recaptcha</span><span>/></span></code>
        <p>
            <strong>{{__('to invalidation recaptcha use below code in your validation codes')}}</strong>
        </p>
        <code dir="ltr" class=" mb-3 block p-3 bg-gray-50 dark:bg-slate-700 text-gray-700 dark:text-gray-200">"g-recaptcha-response" => ["required" , New \Modules\Captcha\App\Rules\RecaptchaRule ] </code>

    </x-main::box>
</x-main::admin-layout>
