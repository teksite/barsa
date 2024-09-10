<div class="grid gap-12 md:grid-cols-2 lg:grid-cols-5">
    <x-main::box class="lg:col-span-3">
        <form action="{{route('admin.settings.captcha.update')}}" method="POST">
            @csrf @method('PATCH')
        <input type="hidden" class="hidden" name="type" value="google_v2">
        <div class="my-3">
            <div class="flex items-center gap-3">
                <div class="mb-3 ">
                    <div class="flex gap-6 items-center justify-start">
                        <div class="flex justify-start gap-1 items-start">
                            <x-main::input-label for="enable" value="{{__('activate')}}"/>
                            <x-main::input-radio id="enable" class="block mt-1 accent-green-800" name="stance"
                                                 value="on"  :checked="$data->stance == 'on'" />
                        </div>
                        <div class="flex justify-start gap-1 items-start">
                            <x-main::input-label for="disabled" value="{{__('deactivate')}}"/>
                            <x-main::input-radio id="disabled" class="block mt-1 accent-green-800" name="stance"
                                                 value="off" :checked="$data->stance != 'on'" />
                        </div>
                    </div>
                    <x-main::input-error :messages="$errors->get('stance')" class="mt-2"/>

                </div>

            </div>
            <x-main::input-error :messages="$errors->get('stance')" class="mt-2"/>
        </div>

        <div class="my-3">
            <x-main::input-label for="siteKey" value="site key"/>
            <x-main::input-text dir="ltr" id="siteKey" class="block mt-1 w-full" type="text" name="site_key"
                                :value="old('site_key') ?? $data->value['site_key'] ?? '' "/>
            <x-main::input-error :messages="$errors->get('site_key')" class="mt-2"/>
        </div>

        <div class="my-3">
            <x-main::input-label for="secretKey" value="secret key"/>
            <x-main::input-text dir="ltr" id="secretKey" class="block mt-1 w-full" type="text" name="secret_key"
                                :value="old('site_secret')  ??  $data->value['secret_key'] ?? '' "/>
            <x-main::input-error :messages="$errors->get('secret_key')" class="mt-2"/>
        </div>

            <div class="flex items-center justify-end my-3">
                <x-main::button-primary type="submit" role="submit">
                    {{__('update')}}
                </x-main::button-primary>

            </div>
        </form>
    </x-main::box>
    <x-main::box class="lg:col-span-2">
        <div class="overflow-y-scroll">
            <p>
                {{__('to use google recaptcha validation, first of all get your secret and site key from below link, copy them in proper fields of this window. then enable the validation')}}
            </p>
            <a href="https://www.google.com/recaptcha/about/" rel="nofollow" target="_blank" class="regular block mb-3">
                Google Recaptcha v2 - visible
            </a>
            <p>
                {{__('you should place captcha component in your form to see the captcha field')}}
            </p>
            <p><strong>{{__('component')}}</strong></p>
                <code dir="ltr" class=" mb-3 block p-3 bg-gray-50 dark:bg-slate-700 text-gray-700 dark:text-gray-200"><span><</span><span>x-captcha::googlev2</span><span>/></span></code>

            <p>
                {{__('to implement google ra-captcha v2 after submitting your forms by clients, you should add the below rule in your request file or validation methods')}}
            </p>
            <code dir="ltr" class=" mb-3 block p-3 bg-gray-50 dark:bg-slate-700 text-gray-700 dark:text-gray-200">"g-recaptcha-response" => ["required" , New \Modules\Captcha\App\Rules\GoogleRecaptchaV2Rule ] </code>

        </div>


    </x-main::box>
</div>
