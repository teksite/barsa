<div class="pb-6 pt-12 bg-zinc-800">
    <div class="py-24 grid md:grid-cols-2 xl:grid-cols-4 md:items-start gap-24  w-11/12  mx-auto text-center lg:text-start">
        <section id="footer-col-1" class="footer-col mx-auto w-full">
            <figure class="mb-6">
               <img src="/uploads/logo/logo-white-100x75.png" alt="لوگو شرکت برسا نوین رای" width="100" height="75" class="mx-auto mb-3">
                <figcaption class="text-white text-center">
                    برسا نوین رای اولین شرکت تولید کننده سیستم ساز در ایران
                </figcaption>
            </figure>

            <div class="flex items-center gap-1 justify-between">
                <a href="https://instagram.com/barsanesh" title="{{__('instagram')}} {{config('app.name')}}" target="_blank"
                   class="w-1/6 text-center bg-zinc-900 hover:bg-blue-700 transition-all duration-700 ease-in-out rounded-lg aspect-square flex items-center justify-center">
                    <i class="tkicon instagram stroke-slate-200" size="24"></i>
                </a>
                <a href="https://t.me/barsanesh" title="{{__('telegram')}} {{config('app.name')}}" target="_blank"
                   class="w-1/6 text-center bg-zinc-900 hover:bg-blue-700 transition-all duration-700 ease-in-out rounded-lg aspect-square flex items-center justify-center">
                    <i class="tkicon telegram stroke-slate-200" size="24"></i>
                </a>
                <a href="https://chat.whatsapp.com/DLsAej8Sm0PH0p8fTQvYbq" title="{{__('whatsapp')}} {{config('app.name')}}" target="_blank"
                   class="w-1/6 text-center bg-zinc-900 hover:bg-blue-700 transition-all duration-700 ease-in-out rounded-lg aspect-square flex items-center justify-center">
                    <i class="tkicon whatsapp stroke-slate-200" size="24"></i>
                </a>
                <a href="https://my.linkedin.com/company/barsanesh" title="{{__('linkedin')}} {{config('app.name')}}" target="_blank"
                   class="w-1/6 text-center bg-zinc-900 hover:bg-blue-700 transition-all duration-700 ease-in-out rounded-lg aspect-square flex items-center justify-center">
                    <i class="tkicon linkedin stroke-slate-200" size="24"></i>
                </a>
                <a href="https://goo.gl/maps/NBZUyzbHLsb9h5Zd9" title="{{__('address')}} {{config('app.name')}}" target="_blank"
                   class="w-1/6 text-center bg-zinc-900 hover:bg-blue-700 transition-all duration-700 ease-in-out rounded-lg aspect-square flex items-center justify-center">
                    <i class="tkicon marker-location stroke-slate-200" size="24"></i>
                </a>
            </div>

        </section>

        <section id="footer-col-2" class="footer-col mx-auto w-full">
            <h3 class="!mb-0 text-gray-200">{{__('quick access')}}</h3>
            <hr class="my-3 border-blue-500">
            <nav>
                <ul class="space-y-3 text-gray-200 dark:text-white list-disc list-inside">
                    @if(\Illuminate\Support\Facades\Route::has('courses.index'))
                    <li>
                        <a href="{{route('courses.index')}}">
                            {{__('learning courses')}}
                        </a>
                    </li>
                    @endif
                        @if(\Illuminate\Support\Facades\Route::has('catalogues.index'))
                        <li>
                        <a href="{{route('catalogues.index')}}">
                            {{__('catalogues')}}
                        </a>
                    </li>
                        @endif
                    <li>
                        <a href="/contact-us">
                            {{__('contact us')}}
                        </a>
                    </li>
                    <li>
                        <a href="/demo-request">
                            {{__('request demo')}}
                        </a>
                    </li>
                </ul>
            </nav>
        </section>

        <section id="footer-col-3" class="footer-col mx-auto w-full">
            <h3 class="!mb-0 text-gray-200">{{__('last posts')}}</h3>
            <hr class="my-3 border-blue-500">
            <ul class="space-y-3">
                @foreach(\Modules\Blog\Models\Post::query()->latest()->limit(2)->get() as $post)
                    <li class="group">
                        <div
                            class="flex justify-start items-center gap-3 text-gray-700 hover:text-blue-600 dark:text-gray-200 group-hover:dark:text-blue-200 hover:fill-blue-600 dark:fill-gray-200 group-hover:dark:fill-blue-200">
                            @if($post->featured_image)
                                <img src="{{$post->featured_image}}" alt="{{$post->title}}" width="90" height="60" loading="lazy" decoding="async" fetchpriority="low">
                            @endif
                            <a href="{{$post->path()}}" class="text-white">
                            {{$post->title}}
                            </a>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>

        <section id="footer-col-4" class="footer-col mx-auto w-full">
            <h3 class="!mb-0 text-gray-200">{{__('stay in touch with us')}}</h3>
            <hr class="my-3 border-blue-500">

            <div>
                <x-newsletter />
                <ul class="my-3">
                    <li>
                        <div class="flex gap-3 text-white p-1">
                           <div class="flex gap-1 mt-1">
                               <i class="tkicon marker-location stroke-secondary-600 p-1" size="18"></i>
                               <span class="text-base font-bold">{{__('address')}}:</span>
                           </div>
                            <address>
                                <a href="https://goo.gl/maps/NBZUyzbHLsb9h5Zd9" target="_blank" rel="noopener" title="{{__('address')}} {{config('app.name')}}" class="hover:text-secondary-700 text-sm leading-8">
                                    تهران – خیابان شیراز جنوبی – کوچه آقاعلیخانی شرقی پلاک 5 واحد 2 &zwnj;
                                </a>
                            </address>

                        </div>
                    </li>
                    <li>
                        <div class="flex gap-3 text-white p-1">
                           <div class="flex gap-1 mt-1">
                               <i class="tkicon phone stroke-secondary-600 p-1" size="18"></i>
                               <span class="text-base font-bold">{{__('phone')}}:</span>
                           </div>
                                <a href="tel:00982143000090" target="_blank" rel="noopener" title="آدرس برسا" class="hover:text-secondary-700 text-sm leading-8">
                                    (021) 43000090
                                </a>
                        </div>
                    </li>
                </ul>
            </div>
        </section>
    </div>
</div>

