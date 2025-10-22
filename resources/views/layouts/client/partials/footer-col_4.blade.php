<section id="footer-col-4" class="footer-col mx-auto w-full">
    <h3 class="!mb-0 text-zinc-50">{{__('stay in touch with us')}}</h3>
    <hr class="my-3 border-main_color">
        <ul class="my-3">
            <li class="">
                <div class="flex gap-3 text-zinc-50 p-1 items-start">
                    <div class="flex gap-1 mt-1">
                        <i class="tkicon fill-none stroke-current p-1" data-icon="marker-location" size="28"></i>
                        <span class="text-base font-bold">{{__('address')}}:</span>
                    </div>
                    <address>
                        <a href="https://goo.gl/maps/NBZUyzbHLsb9h5Zd9" target="_blank" rel="noopener"
                           title="{{__('address')}} {{config('app.name')}}"
                           class="regular-white text-sm leading-8">
                            {{app()->getLocale() == 'fa' ? config('theme.address_farsi') : config('theme.address_en') }}
                        </a>
                    </address>
                </div>
            </li>
            <li class="">
                <div class="flex gap-3 text-zinc-50 p-1 items-start ">
                    <div class="flex gap-1 mt-1">
                        <i class="tkicon fill-none stroke-current p-1" data-icon="phone" size="28"></i>
                        <span class="text-base font-bold">{{__('phone')}}:</span>
                    </div>
                    <ul>
                        <li>
                            <a href="tel:00982143000090" target="_blank" rel="noopener"
                               title="{{__('phone')}} {{config('app.name')}}"
                               class="text-sm leading-8 regular-white" dir="ltr">
                                <span class="text-sm">(+98 021)</span> 43000090
                            </a>
                        </li>
                        <li>
                            <a href="tel:00982191304846" target="_blank" rel="noopener"
                               title="{{__('phone')}} {{config('app.name')}}"
                               class="text-sm leading-8 regular-white" dir="ltr">
                                <span class="text-sm">(+98 021)</span> 91304846
                            </a>

                        </li>

                    </ul>
                </div>
            </li>
        </ul>
    <x-theme.footer-social/>
</section>


