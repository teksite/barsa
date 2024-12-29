<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.appearance.theme.edit')}}</x-slot>
    @if(isset($data['homepage_banners']) && count($data['homepage_banners']))
        <header>
            <div dir="rtl" class="swiper" id="homepageSlider">
                <div class="swiper-wrapper">
                    @foreach($data['homepage_banners'] as $banner)
                        <div class="swiper-slide min-h-screen-1/2  w-screen-1/2 main-slider-{{$loop->iteration}}">
                            <div class="w-full min-h-screen-1/2  w-screen-1/2 lg:h-[600px] bg-cover bg-center bg-no-repeat homepageSlider_background overflow-hidden">
                                <img src="{{$banner['background']}}" alt="{{$banner['title']}}" loading="lazy" width="1900" height="600"
                                     class="w-full h-full absolute inset-0 -z-10" fetchpriority="high" decoding="sync">
                                <div class="w-full h-full p-12 grid items-center gap-6 lg:grid-cols-2">
                                    <div class="homepageSlider_desc_box order-2 lg:order-1">
                                <span class="h1 font-bold mb-12 block homepageSlider_title">
                                   {{$banner['title']}}
                                </span>
                                        @if($banner['description'])
                                            <span class="p text-lg block homepageSlider_description">
                                                 {!! $banner['description'] !!}
                                            </span>
                                        @endif
                                        <div class="flex flex-col md:flex-row items-center gap-6 my-6">
                                            @if(isset($banner['link1_title'] , $banner['link1_url']))
                                                <a href="{{$banner['link1_url']}}"
                                                   class="min-w-72 text-center inline-block bg-primary-900 hover:bg-primary-950 w-fit px-6 py-2 font-bold rounded text-gray-50 homepageSlider_link_1">
                                                    {{$banner['link1_title']}}
                                                </a>
                                            @endif
                                            @if(isset($banner['link2_title'] , $banner['link2_url']))
                                                <a href="{{$banner['link2_url']}}"
                                                   class="min-w-72 text-center inline-block text-primary-900 border border-primary-900 hover:bg-primary-900 hover:text-gray-50 w-fit px-6 py-2 font-bold rounded homepageSlider_link_2">
                                                    {{$banner['link2_title']}}
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="homepageSlider_image_box self-center order-1 lg:order-2">
                                        @isset($banner['image'])
                                            <img src="{{$banner['image']}}" alt="{{$banner['title']}}" width="900"
                                                 height="500" fetchpriority="high" decoding="async" loading="lazy"
                                                 class="homepageSlider_image mx-auto">
                                        @endisset
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </header>
    @endif
    <main id="page-content" class="homePage">
        {{--System Maker--}}
        <section class="pt-24">
            <div class="inner-container ">
                @isset($data['homepage_introduction']['title'])
                    <h1 class="text-center">
                        {{$data['homepage_introduction']['title']}}
                    </h1>
                @endisset
                    @isset($data['homepage_introduction']['body'])
                            {!!$data['homepage_introduction']['body']!!}
                    @endisset
                <div class="flex items-center gap-6 justify-center my-12">
                    <x-link.solid href="/demo-request" text="مطالعه جزئیات بیشتر"/>
                    <x-link.hollow href="/barsa-system-builder/trial-download" text="دانلود نسخه آموزشی" class=""/>
                </div>
                <div class="relative bg-no-repeat bg-center bg-cover bg-theme-process">
                    <div class="relative">
                        <img src="/uploads/images/pages/person-system.png" alt="سیستم ساز برسا نوین رای" width="450"
                             height="404" class="mx-auto" loading="eager" fetchpriority="high" decoding="sync">
                        <span
                            class="w-2/3 lg:1/2 xl:w-1/3 aspect-2/1 rounded-t-full bg-secondary-600 absolute bottom-0 left-1/2 -translate-x-1/2 -z-10 bg-theme-4"></span>

                    </div>
                    <div class="grid gap-6 lg:grid-cols-3 systemsaz-sub">
                        <div
                            class="xl:absolute top-0 start-0 xl:max-w-96 upDownTransition bg-white/50 backdrop-blur shad-lg p-6 rounded-lg border border-slate-200 shadow-lg">
                        <span class="text-sm font-bold text-primary-900">
                          پلتفرم سیستم ساز
                        </span>
                            <hr class="my-3">
                            <span class="p text-sm block">
                            پلتفرم توسعه کم کد نرم افزار + BPMS
                                <br>
با این پلتفرم، بدون دانش برنامه‌نویسی نرم افزارهای فرآیندی بسازید…

                        </span>
                        </div>
                        <div
                            class="xl:absolute top-0 end-0 xl:max-w-96 upDownTransition bg-white/50 backdrop-blur shad-lg p-6 rounded-lg border border-slate-200 shadow-lg">
                       <span class="text-sm font-bold text-primary-900">
                            نرم افزارهای سازمانی آماده

                        </span>
                            <hr class="my-3">
                            <span class="p text-sm block">
                             راهکارهای متنوع نرم افزاری
                                <br>
مجموعه نرم افزارهایی که بر اساس آخرین دانش روز به مدیریت شما کمک می‌کنند…

                        </span>

                        </div>
                        <div
                            class="xl:absolute bottom-12 start-0 xl:max-w-96 upDownTransition bg-white/50 backdrop-blur shad-lg p-6 rounded-lg border border-slate-200 shadow-lg">
                        <span class="text-sm font-bold text-primary-900">
                           انجام پروژه‌های اختصاصی

                        </span>
                            <hr class="my-3">
                            <span class="p text-sm block">
                           نرم افزارهای اختصاصی بدون محدودیت
                                <br>
کافی است هر آنچه نیاز دارید را به ما بگویید؛ در کمترین زمان در اختیار شماست…
                        </span>
                        </div>
                    </div>
                </div>

            </div>
        </section>
        <section class="py-24 bg-zinc-900 bg-no-repeat bg-cover bg-theme-1">
                <h2 class="text-white text-center">
                    نرم افزارهای برسا چه ویژگی‌هایی دارند؟
                </h2>
            <div class="inner-container grid lg:grid-cols-2 xl:grid-cols-4 xl:grid-rows-2 gap-6 items-stretch mt-12" >
                @foreach($data['homepage_features']['items'] ?? [] as $feature)
                    <div @class([
                     'h-full'=>$loop->iteration==1,
                     'h-full xl:col-span-2'=>$loop->iteration==2,
                     'h-full xl:col-span-2 xl:col-start-1 xl:row-start-2'=>$loop->iteration==3,
                     'h-full xl:col-start-3 xl:row-start-2'=>$loop->iteration==4,
                     'h-full xl:col-start-4 xl:row-start-1'=>$loop->iteration==5,
                     'h-full xl:col-start-4 xl:row-start-2'=>$loop->iteration==6,
                    ])>
                        <div class="border border-gray-200 rounded-lg p-3 h-full">
                            @isset($feature['title'])
                                <h3 class="!text-gray-200">
                                    {{$feature['title']}}
                                </h3>
                            @endisset

                            @isset($feature['description'])
                                <p class="text-sm !text-white leading-7">
                                    {!!  $feature['description']!!}

                                </p>
                            @endisset
                            @isset($feature['url']['title'],$feature['url']['address'])
                            <div>
                                 <a href="{{$feature['url']['address']}}" title="{{$feature['url']['title']}}" class="mt-6 mx-auto w-full text-white text-center block py-2 bg-gray-700 hover:bg-gray-800 rounded">
                                     {{$feature['url']['title']}}
                                 </a>
                            </div>
                    @endisset
                    </div>
                    </div>
                @endforeach
            </div>

        </section>
        {{--Solutions--}}
        @isset($data['homepage_solutions'])
        <div class="relative bg-slate-200 py-24">
            <div class="inner-container">
               @foreach($data['homepage_solutions']['items'] ?? [] as $solution)
                    <div class="sticky top-0 min-h-screen-2/3 flex items-center">
                    <section class=" grid gap-12 xl:grid-cols-2 p-6 items-center bg-slate-200">
                        <div>
                            <h3 class="lg:text-3xl">
                                {{$solution['title']}}
                            </h3>
                            <hr class="border-slate-300">
                           {!! $solution['description'] !!}
                            @isset($solution['url']['title'] , $solution['url']['address'])
                            <a class="text-primary-700 hover:text-primary-900 font-bold text-sm" title="{{$solution['url']['title']}}" href="{{$solution['url']['address']}}">{{$solution['url']['title']}}</a>
                            @endisset
                        </div>
                        <div>
                            <img src="{{$solution['image']}}" width="900" height="600" alt="{{$solution['title']}} برسا نوین رای" class="w-full mx-auto" loading="lazy" decoding="auto" fetchpriority="low">
                        </div>
                    </section>
                </div>
               @endforeach
            </div>
        </div>
        @endisset

        {{--customers and about--}}
        <div class="pt-24 pb-12 bg-gray-50 shadow-inner">
            <div class="inner-container grid gap-12 lg:grid-cols-2">
                <div>
                    @isset($data['homepage_about']['title'])
                        <h2>
                          {!! $data['homepage_about']['title'] !!}
                        </h2>
                    @endisset
                        @isset($data['homepage_about']['body'])
                      {!! $data['homepage_about']['body'] !!}
                    @endisset
                </div>
                <div>
                    @isset($data['homepage_about']['image'])
                        <img src="{{$data['homepage_about']['image']}}" alt="درباره برسا نوین رای" width="682"
                             height="512" loading="lazy" fetchpriority="low" decoding="async" type="image/svg+xml"
                             class="w-1/2 sm:w-1/3 lg:w-2/3 h-auto mx-auto lg:me-0 lg:ms-auto">
                    @endisset

                </div>

            </div>
            <p class="text-center mb-6">
                <b>
                برسا با افتخار، بزرگترین و معتبرترین سازمان‌ها و شرکت‌های ایران را در فهرست مشتریان خود دارد.
            </b>
            </p>
            <div class="mt-12 w-11/12 mx-auto">
                @if(isset($data['homepage_customers']) && count($data['homepage_customers']))
                    <div dir="rtl" class="swiper" id="homepageCustomers">
                        <ul class="swiper-wrapper">
                        @foreach(\Modules\Customer\Models\Customer::query()->whereIn('id' , $data['homepage_customers'])->get() as $customer)
                            <li class="swiper-slide">
                                <figure class="group">
                                    <img src="{{$customer->icon}}" alt="{{$customer->title}} مشتری برسا نوین رای" width="50" height="50"
                                         class="grayscale group-hover:grayscale-0 mx-auto" loading="lazy"
                                         fetchpriority="low" decoding="async">
                                    <figcaption class="p text-sm !text-center mx-auto">
                                        {{$customer->title}}
                                    </figcaption>
                                </figure>
                            </li>
                        @endforeach
                    </ul>
                        <div class="flex items-center justify-center mt-12">
                            <a href="{{route('customers.index')}}" title="{{__('all :title',['title'=>__('customers')])}}" class="text-primary-900 font-bold text-base">
                                {{__('all :title',['title'=>__('customers')])}}
                            </a>
                        </div>
                @endif
            </div>
        </div>
        </div>

        {{--Posts--}}
        <section class="min-h-screen-1/2 py-24 mx-auto w-11/12">
            <div>
               <div class="flex items-center gap-3 mb-6">
                   <h2 class="min-w-fit !mb-0">
                       {{__('last posts')}}
                   </h2>
                   <hr class="w-full">
                   <a class="min-w-fit link-regular" href="{{route('posts.index')}}" title="{{__('visit :title',['title'=>__('posts')])}}">{{__('all')}}</a>
               </div>
                <ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-5">
                    @foreach(\Modules\Blog\Models\Post::query()->latest()->take(5)->get() as $post)
                        <li>
                            <article class="rounded-lg border border-slate-200 shadow overflow-hidden h-full flex flex-col justify-between">
                                <div>
                                    <header>
                                        @if($post->featured_image)
                                            <img src="{{$post->featured_image}}" alt="{{$post->title}}" width="600"
                                                 height="300"
                                                 loading="lazy" decoding="async" fetchpriority="low" class="max-w-full">
                                        @endif
                                        <h3 class="text-lg text-center my-3">
                                            <a href="{{$post->path()}}">

                                                {{$post->title}}
                                            </a>
                                        </h3>
                                    </header>
                                </div>
                                <footer class="flex items-center justify-end px-3 py-1">
                                    <a href="{{$post->path()}}" class="regular">
                                        {{__('read')}}
                                    </a>
                                </footer>

                            </article>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    </main>
</x-client-layout>
