<div class="-mb-16 mt-6 w-11/12 xl:w-3/4 relative mx-auto">
    <x-box class="rounded grid grid-cols-3 gap-6 p-3 divide-x-2 divide-gray-200" dir="ltr">
        <div class="flex gap-1 items-center justify-center p-3" dir="{{ app()->getLocale() == 'fa' ? 'rtl' : 'ltr'}}">
            <div class="flex items-center gap-6">
                <a href="tel:00982143000090" title="{{__('phone')}} {{__(config('app.name'))}}" class="regular">
                    <i class="tkicon fill-none stroke-current" size="42" data-icon="phone"></i>
                </a>
                <div class="flex-col gap-1 hidden lg:flex">
                         <span class="text-gray-700 text-sm font-bold">
                            {{__('phone')}}
                         </span>
                    <hr class="my-1">
                    <a href="tel:00982143000090" title="{{__('phone')}} {{__(config('app.name'))}}"
                       class="regular text-lg font-bold">
                        021-43000090
                    </a>
                </div>
            </div>
        </div>
        <div class="flex gap-1 items-center justify-center p-3" dir="{{app()->getLocale() == 'fa' ? 'rtl' : 'ltr'}}">

            <div class="flex items-center gap-6">
                <a href="mailto:info@barsasoft.com" title="{{__('email')}} {{__(config('app.name'))}}" class="regular">
                    <i class="tkicon fill-none stroke-current" size="42" data-icon="mail"></i>
                </a>
                <div class="flex-col gap-1 hidden lg:flex">
                         <span class="text-gray-700 text-sm font-bold">
                            {{__('email')}}
                         </span>
                    <hr class="my-1">
                    <a href="mailto:info@barsasoft.com" title="{{__('email')}} {{__(config('app.name'))}}"
                       class="regular text-lg font-bold">
                        info@barsasoft.com
                    </a>
                </div>
            </div>

        </div>
        <div class="flex gap-1 items-center justify-center p-3" dir="{{ app()->getLocale() == 'fa' ? 'rtl' : 'ltr'}}">
            <div class="flex items-center gap-6">
                <a href="/demo-request" title="{{__('request demo')}}" class="regular">
                    <i class="tkicon fill-none stroke-current" size="42" data-icon="demo"></i>
                </a>
                <div class="flex-col gap-1 hidden lg:flex">
                         <span class="text-gray-700 text-sm font-bold">
                             {{__('demo')}}
                         </span>
                    <hr class="my-1">
                    <a href="/demo-request" title="لینک درخواست دمو" class="regular text-lg font-bold">
                        {{__('request demo form')}}
                    </a>
                </div>
            </div>
        </div>
    </x-box>
</div>

