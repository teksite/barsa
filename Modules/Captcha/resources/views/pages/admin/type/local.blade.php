<div class="grid gap-12 md:grid-cols-2 lg:grid-cols-5">
    <x-main::box class="lg:col-span-3">
        <form action="{{route('admin.settings.captcha.update')}}" method="POST">
            @csrf @method('PATCH')
            <input type="hidden" class="hidden" name="type" value="local">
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
                {{__('to use local recaptcha validation, enable this the validation')}}
            </p>
            <p>
                {{__('you should place captcha component in your form to see the captcha field')}}
            </p>
            <p><strong>{{__('component')}}</strong></p>
            <code dir="ltr" class=" mb-3 block p-3 bg-gray-50 dark:bg-slate-700 text-gray-700 dark:text-gray-200"><span><</span><span>x-captcha::local</span><span>/></span></code>

            <p>
                {{__('to implement google ra-captcha v2 after submitting your forms by clients, you should add the below rule in your request file or validation methods')}}
            </p>
            <code dir="ltr" class=" mb-3 block p-3 bg-gray-50 dark:bg-slate-700 text-gray-700 dark:text-gray-200">"g-recaptcha-response" => ["required" , New \Modules\Captcha\App\Rules\LocalRecaptchaRule ] </code>

        </div>


    </x-main::box>
</div>
