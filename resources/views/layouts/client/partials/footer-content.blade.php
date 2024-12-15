<div class="pb-6 pt-12 bg-zinc-800">
    <div class="pt-24 mb-24 grid md:grid-cols-2 xl:grid-cols-4 md:items-start gap-24 w-11/12 mx-auto text-center lg:text-start">
        <section id="footer-col-1" class="footer-col mx-auto w-full">
            <figure class="mb-6">
               <img src="/uploads/logo/logo-white-100x75.png" alt="لوگو شرکت برسا نوین رای" width="100" height="75" class="mx-auto mb-3">
                <figcaption class="text-gray-200 text-center">
                   {{__('Barsa Novin Ray, the first company produces systemsaz in Iran')}}
                </figcaption>
            </figure>

            <div class="flex items-center gap-1 justify-between">
                <a href="https://instagram.com/barsanesh" title="{{__('instagram')}} {{__(config('app.name'))}}" target="_blank"
                   class="w-1/6 text-center bg-zinc-900 hover:bg-blue-700 transition-all duration-700 ease-in-out rounded-lg aspect-square flex items-center justify-center">
                    <i class="tkicon fill-none stroke-slate-200" size="24" data-icon="instagram"></i>
                </a>
                <a href="https://t.me/barsanesh" title="{{__('telegram')}} {{__(config('app.name'))}}" target="_blank"
                   class="w-1/6 text-center bg-zinc-900 hover:bg-blue-700 transition-all duration-700 ease-in-out rounded-lg aspect-square flex items-center justify-center">
                    <i class="tkicon fill-none stroke-slate-200" size="24" data-icon="telegram"></i>
                </a>
                <a href="https://chat.whatsapp.com/DLsAej8Sm0PH0p8fTQvYbq" title="{{__('whatsapp')}} {{__(config('app.name'))}}" target="_blank"
                   class="w-1/6 text-center bg-zinc-900 hover:bg-blue-700 transition-all duration-700 ease-in-out rounded-lg aspect-square flex items-center justify-center">
                    <i class="tkicon fill-none stroke-slate-200" size="24" data-icon="whatsapp"></i>
                </a>
                <a href="https://my.linkedin.com/company/barsanesh" title="{{__('linkedin')}} {{__(config('app.name'))}}" target="_blank"
                   class="w-1/6 text-center bg-zinc-900 hover:bg-blue-700 transition-all duration-700 ease-in-out rounded-lg aspect-square flex items-center justify-center">
                    <i class="tkicon fill-none stroke-slate-200" size="24" data-icon="linkedin"></i>
                </a>
                <a href="https://goo.gl/maps/NBZUyzbHLsb9h5Zd9" title="{{__('address')}} {{config('app.name')}}" target="_blank"
                   class="w-1/6 text-center bg-zinc-900 hover:bg-blue-700 transition-all duration-700 ease-in-out rounded-lg aspect-square flex items-center justify-center">
                    <i class="tkicon fill-none stroke-slate-200" size="24" data-icon="marker-location"></i>
                </a>
            </div>

        </section>

        <section id="footer-col-2" class="footer-col mx-auto w-full">
            <h3 class="!mb-0 text-gray-200">{{__('quick access')}}</h3>
            <hr class="my-3 border-blue-500">
            <nav>
                <ul class="space-y-3 text-gray-200 list-disc list-inside">
                    @if(Route::has('courses.index'))
                    <li>
                        <a href="{{route('courses.index')}}" class="hover:text-secondary-600">
                            {{__('learning courses')}}
                        </a>
                    </li>
                    @endif
                        @if(Route::has('catalogues.index'))
                        <li>
                        <a href="{{route('catalogues.index')}}" class="hover:text-secondary-600">
                            {{__('catalogues')}}
                        </a>
                    </li>
                        @endif
                    <li>
                        <a href="/contact-us" class="hover:text-secondary-600">
                            {{__('contact us')}}
                        </a>
                    </li>
                    <li>
                        <a href="/demo-request" class="hover:text-secondary-600">
                            {{__('request demo')}}
                        </a>
                    </li>
                </ul>
            </nav>
        </section>

        <section id="footer-col-3" class="footer-col mx-auto w-full">
            <h3 class="!mb-0 text-gray-200">{{__('last posts')}}</h3>
            <hr class="my-3 border-blue-500">
            <ul class="space-y-3 text-gray-200 list-disc list-inside">
                @foreach(\Modules\Blog\Models\Post::query()->latest()->limit(3)->get() as $post)
                    <li class="group">
                        <a href="{{$post->path()}}" class="text-gray-200 hover:text-secondary-600 text-base">
                        {{$post->title}}
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>

        <section id="footer-col-4" class="footer-col mx-auto w-full">
            <h3 class="!mb-0 text-gray-200">{{__('stay in touch with us')}}</h3>
            <hr class="my-3 border-blue-500">

            <div>
                <x-newsletter.load />
                <ul class="my-3">
                    <li>
                        <div class="flex gap-3 text-gray-200 p-1 hover:text-secondary-700 items-start">
                           <div class="flex gap-1 mt-1">
                               <i class="tkicon fill-none stroke-current p-1" data-icon="marker-location" size="28"></i>
                               <span class="text-base font-bold">{{__('address')}}:</span>
                           </div>
                            <address>
                                <a href="https://goo.gl/maps/NBZUyzbHLsb9h5Zd9" target="_blank" rel="noopener" title="{{__('address')}} {{config('app.name')}}" class="hover:text-secondary-700 text-sm leading-8">
                                   {{app()->getLocale() == 'fa' ? config('theme.address_farsi') : config('theme.address_en') }}
                                </a>
                            </address>

                        </div>
                    </li>
                    <li>
                        <div class="flex gap-3 text-gray-200 p-1 hover:text-secondary-700 items-start">
                           <div class="flex gap-1 mt-1">
                               <i class="tkicon fill-none stroke-current p-1" data-icon="phone" size="28"></i>
                               <span class="text-base font-bold">{{__('phone')}}:</span>
                           </div>
                           <a href="tel:00982143000090" target="_blank" rel="noopener" title="{{__('phone')}} {{config('app.name')}}" class="text-sm leading-8" dir="ltr">
                               <span class="text-sm">(+98 021)</span> 43000090
                           </a>
                        </div>
                    </li>
                </ul>
            </div>
        </section>
    </div>
</div>

