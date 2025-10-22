<div class="-mb-16 mt-6 w-11/12 xl:w-3/4 relative mx-auto">
    <x-box class="grid grid-cols-3 gap-6 p-3 divide-x-2 divide-zinc-300">
        <div class="flex gap-1 items-center justify-center p-3">
            <div class="flex items-center gap-6">
                <a href="/demo-request" title="{{__('request demo')}}" class="regular">
                    <i class="tkicon" size="42" data-icon="demo"></i>
                </a>
                <div class="flex-col gap-1 hidden lg:flex">
                         <span class="text-zinc-600 text-sm font-bold">
                             {{__('demo')}}
                         </span>
                    <hr class="my-1">
                    <a href="/demo-request" title="{{__('request demo form')}}" class="regular font-bold">
                        {{__('request demo form')}}
                    </a>
                </div>
            </div>
        </div>
        <div class="flex gap-1 items-center justify-center p-3">
            <div class="flex items-center gap-6">
                <a href="tel:00982143000090" title="{{__('phone')}} {{__(config('app.name'))}}" class="regular">
                    <i class="tkicon" size="42" data-icon="phone"></i>
                </a>
                <div class="flex-col gap-1 hidden lg:flex">
                         <span class="text-zinc-600 text-sm font-bold">
                            {{__('phone')}}
                         </span>
                    <hr class="my-1">
                    <a href="tel:00982143000090" title="{{__('phone')}} {{__(config('app.name'))}}"
                       class="regular font-bold">
                        021-43000090
                    </a>
                </div>
            </div>
        </div>
        <div class="flex gap-1 items-center justify-center p-3">
            <div class="flex items-center gap-6">
                <a href="mailto:info@barsasoft.com" title="{{__('email')}} {{__(config('app.name'))}}" class="regular">
                    <i class="tkicon" size="42" data-icon="mail"></i>
                </a>
                <div class="flex-col gap-1 hidden lg:flex">
                         <span class="text-zinc-600 text-sm font-bold">
                            {{__('email')}}
                         </span>
                    <hr class="my-1">
                    <a href="mailto:info@barsasoft.com" title="{{__('email')}} {{__(config('app.name'))}}"
                       class="regular font-bold">
                        info@barsasoft.com
                    </a>
                </div>
            </div>
        </div>
    </x-box>
</div>

