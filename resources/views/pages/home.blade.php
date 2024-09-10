<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.appearance.theme.edit')}}</x-slot>
    @if(isset($data['homepage_banners']) && count($data['homepage_banners']))
        <header>
            <div dir="rtl" class="swiper" id="homepageSlider">
                <div class="swiper-wrapper">
                    @foreach($data['homepage_banners'] as $banner)
                        <div class="swiper-slide min-h-screen-1/2">
                            <div
                                class="w-full min-h-screen-1/2 lg:h-[600px] bg-cover bg-center bg-no-repeat homepageSlider_background overflow-hidden">
                                <img src="{{$banner['background']}}" alt="{{$banner['title']}}" loading="lazy"
                                     class="w-full h-full absolute inset-0 -z-10" fetchpriority="high" decoding="sync">

                                <div class="w-full h-full p-12 grid items-center gap-6 lg:grid-cols-2">
                                    <div class="homepageSlider_desc_box">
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
                                                   class="min-w-72 text-center inline-block bg-primary-900 hover:bg-primary-950 w-fit px-12 py-3 font-bold rounded text-gray-50 homepageSlider_link_1">
                                                    {{$banner['link1_title']}}
                                                </a>
                                            @endif
                                            @if(isset($banner['link2_title'] , $banner['link2_url']))
                                                <a href="{{$banner['link2_url']}}"
                                                   class="min-w-72 text-center inline-block text-primary-900 border border-primary-900 hover:bg-primary-900 hover:text-gray-50 w-fit px-12 py-3 font-bold rounded homepageSlider_link_2">
                                                    {{$banner['link2_title']}}
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="homepageSlider_image_box">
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
                <h1 class="text-center">
                    برسا نوین رای چگونه به شما کمک می‌کند؟
                </h1>
                <p class="text-center-justify">
                    برسا با ارائه پلتفرم سیستم‌ ساز، به سازمان‌ها این امکان را می‌دهد که نرم‌ افزارهای مورد نیازشان را بدون نیاز به دانش عمیق برنامه‌نویسی و با سرعت بالا طراحی و پیاده‌سازی کنند. سیستم‌ ساز برسا یک ابزار قدرتمند و منعطف است که کمک می‌کند تا سازمان‌ها نیازهای خاص خود را به نرم افزارهای فرآیندگرا تبدیل کنند. علاوه بر سیستم ساز، برسا مجموعه‌ای از راهکارهای فرآیند محور آماده، بر اساس آخرین دانش و استانداردهای روز نیز در اختیار سازمان‌ها قرار می‌دهد. سازمان‌های می‌توانند به سادگی این راهکارها را به کار گرفته و بهره‌وری و کارآمدی را در سازمان خود افزایش دهند. با برسا، سازمان‌ها دیگر محدود به نرم‌ افزارهای از پیش‌ساخته نیستند و می‌توانند نرم‌ افزارهایی دقیقا مطابق با نیازهای خود ایجاد کنند.

                </p>
                <div class="flex items-center gap-6 justify-center my-12">
                    <x-links.link-solid href="/demo-request" :text="__('more details')"/>
                    <x-links.link-hollow href="/barsa-system-builder/trial-download" :text="__('trial version')"/>
                </div>
                <div class="relative bg-no-repeat bg-center bg-cover bg-theme-process">
                    <div class="relative">
                        <img src="/uploads/images/pages/person-system.png" alt="سیستم ساز برسا نوین رای" width="450"
                             height="auto" class="mx-auto" loading="eager" fetchpriority="high" decoding="sync">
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
                <div>
                    <div class="border border-gray-200 rounded-lg p-3 h-full">
                        <h3 class="!text-gray-200">
                            یکپارچه با سایر نرم افزارهای سازمان
                        </h3>
                        <p class="text-sm text-white leading-7">
                            با سیستم‌های جزیره‌ای خداحافظی کنید و همه چیز را در یک میز کار مدیریت کنید…

                        </p>
                    </div>
                </div>
                <div class="h-full xl:col-span-2">
                    <div class="border border-gray-200 rounded-lg p-3 h-full">
                        <h3 class="!text-gray-200">
                            قابلیت فرآیندگرایی
                        </h3>
                        <p class="text-sm text-white leading-7">
                            تمام نرم‌ افزارهای برسا از قابلیت فرآیندگرایی برخوردارند، به این معنا که می‌توانند به صورت خودکار و هماهنگ با فرآیندهای کسب‌ و کار شما عمل کنند. نرم افزارهای تولید شده توسط سیستم ساز برسا می‌توانند از فرآیند ساز موجود در سیستم ساز بهره‌مند شوند.

                        </p>
                    </div>
                </div>
                <div class="h-full xl:col-span-2 xl:col-start-1 xl:row-start-2">
                    <div class="border border-gray-200 rounded-lg p-3 h-full">
                        <h3 class="!text-gray-200">
                            قابل اجرا روی انواع سیستم عامل‌ها و PWA

                        </h3>
                        <p class="text-sm text-white leading-7">
                            تمام نرم‌ افزارهای برسا قابلیت نصب و اجرا بر روی انواع سیستم‌ عامل‌ها را دارند، از جمله ویندوز، مک و لینوکس، اندروید و IOS. این انعطاف‌پذیری به سازمان‌ها اجازه می‌دهد که با هر وسیله‌ای که کار می‌کنند، از نرم‌ افزارهای برسا بهره‌مند شوند و بدون نگرانی از سازگاری، بهترین عملکرد را تجربه کنند.

                        </p>
                    </div>
                </div>
                <div class="h-full xl:col-start-3 xl:row-start-2">
                    <div class="border border-gray-200 rounded-lg p-3 h-full">
                        <h3 class="!text-gray-200">
                            قابلیت توسعه و شخصی‌سازی

                        </h3>
                        <p class="text-sm text-white leading-7">
                            در برسا نداریم، نداریم! اینجا همه چیز قابل توسعه و شخصی سازی است…
                        </p>
                    </div>
                </div>
                <div class="h-full xl:col-start-4 xl:row-start-1 ">
                    <div class="border border-gray-200 rounded-lg h-full overflow-hidden">
                       <div class="p-3">
                           <h3 class="!text-gray-200">
                               پیاده‌سازی دانش روز
                           </h3>
                           <p class="text-sm text-white leading-7">
                               علم هر روز در حال پیشرفت است. برسا از این پیشرفت عقب نمی‌ماند! تمام راهکارها و نرم افزارهای برسا بر اساس دانش روز تولید شده‌اند و توسعه می‌یابند…
                           </p>
                       </div>
                    </div>
                </div>
                <div class="h-full xl:col-start-4 xl:row-start-2 ">
                    <div class="border border-gray-200 rounded-lg h-full overflow-hidden">
                        <div class="p-3">

                            <p class="text-sm text-white leading-7">
                                آماده‌اید تا با امکانات منحصر به فرد نرم ‌افزارهای برسا آشنا شوید؟ برای کشف قابلیت‌های راهکارهای هوشمند ما، روی دکمه دموی نرم‌افزارها کلیک کنید و کارایی و هوشمندی نرم‌ افزارهای برسا را از نزدیک لمس کنید.                            </p>
                        </div>
                        <a href="/demo-request" title="{{__('request demo')}}" class="mt-6 mx-auto w-full text-white text-center block py-2 bg-gray-700 hover:bg-gray-800 ">
                            {{__('request demo')}}
                        </a>

                    </div>
                </div>
            </div>

        </section>
        {{--Solutions--}}
        <div class="min-h-screen-1/2 bg-white flex items-center py-12">
            <section class="inner-container grid gap-6 lg:grid-cols-2 p-6 items-center">
                <div>
                    <h3 class="lg:text-6xl">
                        اتوماسیون اداری
                    </h3>
                    <p>
                        نرم افزار اتوماسیون ساده را کنار بگذارید. برسا، تجربه‌ای نوین و هوشمند از اتوماسیون اداری
                    </p>
                        <a class="text-primary-700 hover:text-primary-900 font-bold text-sm" title="مشاهده راهکار  اتوماسیون اداری" href="/solutions/office-automation-system">مشاهده راهکار  اتوماسیون اداری</a>
                </div>
                <div>
                    <img src="/uploads/images/pages/automation-intro.png" width="900" height="600" alt="اتوماسیون اداری برسا نوین رای" class="w-4/5 mx-auto" loading="lazy" decoding="auto" fetchpriority="low">
                </div>
            </section>
        </div>
        <div class="min-h-screen-1/2 bg-slate-200 flex items-center py-12">
            <section class="inner-container grid gap-6 lg:grid-cols-2 p-6 items-center">
                <div class="order-2 lg:order-2">
                    <h3 class="lg:text-6xl">
                        منابع انسانی
                    </h3>
                    <p>
                        همگام با استانداردهای بین‌المللی منابع انسانی، از استخدام تا ارتقاء، مدیریت آسان با برسا
                    </p>
                        <a class="text-primary-700 hover:text-primary-900 font-bold text-sm"  title="مشاهده راهکار  منابع انسانی" href="/solutions/human-resource-system">مشاهده راهکار  منابع انسانی</a>
                </div>
                <div class="order-2 lg:order-1">
                    <img src="/uploads/images/pages/hr-intro.png" width="900" height="600" alt="مدیریت منابع انسانی برسا نوین رای" class="w-4/5 mx-auto" loading="lazy" decoding="auto" fetchpriority="low">
                </div>
            </section>
        </div>
        <div class="min-h-screen-1/2 bg-white flex items-center py-12">
            <div class="inner-container grid gap-6 lg:grid-cols-2 p-6 items-center">
              <div>
                  <h3 class="lg:text-6xl">
                      دولت هوشمند
                  </h3>
                  <p>
                      برسا، راه حل شما برای پیوستن بی دردسر به دنیای دولت هوشمند، کلید ارتقاء کارایی و شفافیت
                  </p>
                      <a class="text-primary-700 hover:text-primary-900 font-bold text-sm" title="مشاهده راهکار دولت هوشمند" href="/solutions/e-government">مشاهده راهکار دولت هوشمند</a>
              </div>
                <div>
                    <img src="/uploads/images/pages/egov-intro.png" width="900" height="600" alt="دولت هوشمند و دولت الکترونیک برسا نوین رای" class="w-4/5 mx-auto" loading="lazy" decoding="auto" fetchpriority="low">
                </div>
            </div>
        </div>
        <div class="min-h-screen-1/2 bg-slate-200 flex items-center py-12">
            <div class="inner-container grid gap-6 lg:grid-cols-2 p-6 items-center">
               <div class="order-2 lg:order-2">
                   <h3 class="lg:text-6xl">
                       مدیریت هلدینگ
                   </h3>
                   <p>
                       مدیریت یکپارچه و هوشمندانه هلدینگ، کنترل مؤثر و تحلیل جامع تمامی شرکت‌های زیرمجموعه
                   </p>
                       <a class="text-primary-700 hover:text-primary-900 font-bold text-sm"  title="مشاهده راهکار مدیریت هلدینگ"  href="/solutions/corporate-governance">مشاهده راهکار مدیریت هلدینگ</a>
               </div>
                <div class="order-2 lg:order-1">
                    <img src="/uploads/images/pages/holdings-intro.png" width="900" height="600" alt="مدریریت هلدینگ برسا نوین رای" class="w-4/5 mx-auto" loading="lazy" decoding="auto" fetchpriority="low">

                </div>

            </div>
        </div>

        {{--customers and about--}}
        <div class="pt-24 pb-12 bg-gray-50 shadow-inner">
            <div class="inner-container grid gap-12 lg:grid-cols-2">
                <div>
                    <h2 class="">
                        کمی درباره برسا نوین رای
                    </h2>
                    <p >
                        برسا نوین رای، از سال ۱۳۸۴ به دنیای توسعه نرم‌ افزارهای سازمانی قدم گذاشت و با تیمی از برجسته‌ترین برنامه‌نویسان و تحلیلگران کشور، راهی جدید در دنیای فناوری باز کرد. در این مسیر، سه اصل ارزشمند دانش، تجربه و مسئولیت‌پذیری همیشه چراغ راه تیم برسا نوین رای بوده است. یکی از بزرگترین دستاوردهای این مسیر، ثبت "سیستم ساز" برای اولین بار در ایران است.
                    </p>
                    <p>
                        امروز، برسا نه‌ تنها پلتفرم بی رقیب سیستم ساز و نرم‌افزارهای پیشرفته و سفارشی‌سازی‌شده به سازمان‌ها ارائه می‌دهد، بلکه با ارائه خدمات پس از فروش و پشتیبانی قدرتمند، همراه همیشگی مشتریان خود است. اگر به دنبال تحول در کسب‌وکار خود هستید، برسا همان جایی است که برای هر نیاز شما راهکاری هوشمندانه دارد.
                    </p>
                </div>
                <div>
                    <img src="/uploads/images/pages/logo-animation.svg" alt="درباره برسا نوین رای" width="682"
                         height="512" loading="lazy" fetchpriority="low" decoding="async" type="image/svg+xml"
                         class="w-1/2 sm:w-1/3 lg:w-2/3 h-auto mx-auto lg:me-0 lg:ms-auto">
                </div>

            </div>
            <p class="text-center mb-6">
                <b>
                برسا با افتخار، بزرگترین و معتبرترین سازمان‌ها و شرکت‌های ایران را در فهرست مشتریان خود دارد.
            </b>
            </p>
            <div class="mt-12">
                @if(isset($data['homepage_customers']) && count($data['homepage_customers']))
                    <div dir="rtl" class="swiper" id="homepageCustomers">
                        <ul class="swiper-wrapper">
                        @foreach(\Modules\Customer\Models\Customer::query()->whereIn('id' , $data['homepage_customers'])->get() as $customer)
                            <li class="swiper-slide">
                                <figure class="group">
                                    <img src="{{$customer->icon}}" alt="{{$customer->title}}" width="50" height="50"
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
{{--                            <x-links.link-hollow :href="route('customers.index')" :title="" :text="__('all :title',['title'=>__('customers')])"/>--}}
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
                            <article class="rounded-lg border border-slate-200 shadow overflow-hidden">
                                <header>
                                    @if($post->featured_image)
                                        <img src="{{$post->featured_image}}" alt="{{$post->title}}" width="600"
                                             height="300"
                                             loading="lazy" decoding="async" fetchpriority="low" class="max-w-full">
                                    @endif
                                    <h3 class="text-lg text-center my-3">
                                        {{$post->title}}
                                    </h3>
                                </header>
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
