<x-client-layout :seo="$seo">
    @php
            $features=[
                ['title'=>__('customers') ,'prefix'=>"+" ,"data-count-start"=>"0" ,"data-count-end"=>"700", "data-count-speed"=>"1000"],
                ['title'=>__('experience') ,'prefix'=>"+" ,"data-count-start"=>"0" ,"data-count-end"=>\Carbon\Carbon::now()->year - 2007, "data-count-speed"=>"1000"],
                ['title'=>__('software') ,'prefix'=>"+" ,"data-count-start"=>"0" ,"data-count-end"=>"90", "data-count-speed"=>"1000"],
                ['title'=>__('colleagues') ,'prefix'=>"+" ,"data-count-start"=>"0" ,"data-count-end"=>"25", "data-count-speed"=>"1000"],
    ];

        $certificates=\Modules\Certificate\Models\Certificate::query()->whereIn('id',[1,3,4,9])->select(['id','title','featured_image'])->get()
    @endphp

    <x-slot name="editAddressPage">{{route('admin.pages.edit',$page)}}</x-slot>

    <main id="page-content" class="about-page">

        <x-banner :title="$page->title" :image="$page->banner" :breadcrumb="$page->breadcrumb()"/>

        <section class="md:mt-24 mb-3 md:mb-24">
            <div class="grid lg:grid-cols-3 gap-6 py-24 inner-container">
                <div class="lg:col-span-2 order-2 lg:order-1">
                    <h2 class="text-center">داستان برسا</h2>
                    <p>
                        <dfn> برسا نوین رای</dfn>
                        در سال 1384 با هدف توسعه برنامه‌های اداری و سازمانی و فعالیت در حوزه برنامه‌نویسی متولد شد.
                    </p>
                    <p>
                        موسسین
                        <strong>برسا نوین رای</strong>
                        که همگی در زمره برنامه‌نویسان ارشد، تحلیلگران و مدیران پروژه‌های بزرگترین
                        شرکت‌های نرم‌افزاری ایران بوده‌اند، با تکیه بر تجربه‌ها تخصص‌های خود، خانواده برسا را تشکیل
                        دادند.
                    </p>
                    <p>
                        همواره در این سال‌ها سه اصل مهم در این خانواده ثابت ماند و آن هم حفظ ارزش دانش و تخصص، تجربه و
                        مسئولیت‌پذیری بود. تیم برسا نوین رای، با دانش به‌روز در زمینه تولید و توسعه نرم‌افزار‌های
                        سازمانی، بهترین راهکارها و استراتژی‌ها را به شرکت‌ها و سازمان‌های محترم ارائه می‌دهد.
                    </p>
                    <p>
                        خدمات ما در برسا نوین رای تنها به فروش محصول محدود نمی‌شود و پس از فروش نیز با بهبود و ارتقا
                        کیفی نرم‌افزار‌های تولیدی و همچنین پشتیبانی خدمات خود، در جهت حفظ رضایت دوستان و مشتریان خود
                        می‌کوشیم.
                    </p>
                </div>
                <div class="self-center order-1 lg:order-2">
                    <figure class="text-center">
                        <img src="{{'/uploads/images/pages/logo-animation.svg'}}"
                             alt="درباره برسا نوین رای"
                             width="682" height="512" loading="lazy" fetchPriority="high" decoding="sync"
                             type="image/svg+xml" class="w-1/2 sm:w-1/3 lg:w-2/3 h-auto mx-auto">
                        <figcaption class="font-bold text-primary-900 text-2xl">
                            {{config('app.name')}}
                            <br/>
                            BARSA NOVIN RAY
                        </figcaption>
                    </figure>
                </div>
            </div>
        </section>

        <div class="">
            <div class="bg-gray-900/75 w-full h-full bg-no-repeat bg-cover bg-center bg-fixed "
                 style="background-image: url('{{'/uploads/images/pages/about-why-banner.jpeg'}}')">
                <div class="bg-gradient-radial from-black/75 to-black/90 py-12">
                    <div class="min-h-screen-1/2 flex flex-col items-center justify-center ">
                        <span class="text-white text-3xl  font-bold text-center my-element">
                            یک پله بالاتر از همه
                        </span>
                        <hr class="mx-auto my-12 w-1/2">
                        <ul class="grid gap-12 grid-cols-2 md:grid-cols-4 text-white justify-center inner-container text-xl lg:text-3xl">
                            @foreach($features as $feature)
                                <li class="border border-secondary-700 rounded-lg ">
                                    <div
                                        class="counterNumber flex flex-col justify-center items-center gap-3 text-white aspect-square bg-gradient-to-bl from-zinc-950/80 to-white/5 backdrop-blur"
                                        data-count-start="{{$feature['data-count-start']}}"
                                        data-count-end="{{$feature['data-count-end']}}"
                                        data-count-speed="{{$feature['data-count-speed']}}">
                                   <span class="text-bold text-center">
                                    {{$feature['title']}}
                                    </span>
                                        <span dir="ltr">{{$feature['prefix']}}<span
                                                class="count">{{$feature['data-count-start']}}</span></span>
                                    </div>
                                </li>
                            @endforeach
                        </ul>

                    </div>
                </div>
            </div>
        </div>

    {{--    <section class="mb-24 bg-gray-300 dark:bg-zinc-900 scroll-trigger scroll-trigger">
            <div class="bg-theme-2 bg-cover bg-no-repeat bg-center bg-opacity-10 relative">
                <div class="inner-container py-24">
                    <h3 class="h1">
                        خط زمانی برسا
                    </h3>
                    <ul class="flex items-center justify-evenly flex-col lg:flex-row">
                        @foreach($times as $time=>$items)
                            <li class=" flex flex-col items-center gap-3 group">
                                <span class="border border-secondary-800 rounded-full w-3 h-3"></span>
                                <span class="">
                                    {{$time}}
                                </span>
                                <x-box class="w-11/12 md:w-1/3 mx-auto absolute bottom-1/2  hidden group-hover:block">
                                    <ul>
                                        @foreach($items as $ttl=>$desc)
                                            <li>
                                                <h3>{{$ttl}}</h3>
                                                <p>{{$desc}}</p>

                                            </li>
                                        @endforeach
                                    </ul>

                                </x-box>
                            </li>
                        @endforeach

                    </ul>
                </div>
            </div>
        </section>--}}

        <div class="my-24">
            <div class="inner-container">
                <p class="md:text-center">
                    در طول این سال‌ها، عملکرد برسا نوین رای مورد ارزیابی‌های دقیق مراجع ذی‌صلاح قرار گرفته و تیم برسا
                    موفق
                    به اخذ مجوزها، گواهینامه‌ها و تقدیرنامه‌های متعددی شده است. از شما دعوت می‌کنیم برای بررسی میزان
                    اعتبار،
                    امنیت و موفقیت برسا، حتما روی دکمه زیر کلیک کرده و مجوزها و گواهینامه‌های ما را بررسی کنید.
                </p>
                <ul class="grid gap-6 grid-cols-2 lg:grid-cols-4 mb-12">
                    @foreach($certificates as $certificate)
                        <li>
                            <div>
                                <img src="{{$certificate->featured_image}}" alt="{{$certificate->title}}" loading="lazy" decoding="async" fetchpriority="low" width="300" height="150" class="w-full h-auto">
                            </div>
                        </li>
                    @endforeach

                </ul>

                <div class="mt-6 flex items-start justify-center">
                    <x-links.link-solid href="http://172.16.176.129/certificates" text="مجوز و تقدیرنامه‌های برسا"/>

                </div>

            </div>
        </div>

        {{--TEAM--}}
        <section class="flex items-center min-h-screen-1/2 mb-12 lg:mb-36">
            <div class="grid md:grid-cols-2 lg:grid-cols-2 gap-6 min-h-screen-1/2 items-center inner-container">
                <div class="order-2 md:order-1">
                    <div class="relative grid lg:grid-cols-1">
                        <div>
                            <img src="{{'/uploads/images/pages/barsa-crew.jpg'}}" alt="تیم برسا نوین رای"
                                 width="400" height="400" class="mx-auto md:mx-1 shadow-lg relative rounded-lg"
                                 loading="lazy" fetchPriority="low" decoding="async" id="team1"
                                 data-aos="fade-left">

                            <i class="tkicon circle-texture fill-gray-300 absolute -z-10 -start-6 -top-8 hidden md:block"
                               view-box="0 0 67 67" size="67"></i>

                        </div>
                        <div class="hidden lg:block lg:absolute top-1/2 -start-1/3 xl:start-1/3">
                            <img src="{{'/uploads/images/pages/barsa-crew-2.jpg'}}"
                                 alt="درباره برسا نوین رای"  id="team2"
                                 width="300" height="300" loading="lazy" fetchPriority="low" decoding="async"
                                 class="border-2 border-slate-200  lg:shadow z-10 relative rounded-lg"
                                 data-aos="fade-right" data-aos-anchor="#team1">
                            <i class="tkicon circle-texture fill-gray-300  absolute z-0 -end-6 -bottom-6 hidden md:block"
                               view-box="0 0 67 67" size="67"></i>
                        </div>
                    </div>
                </div>
                <div class="self-center order-1 md:order-2 " data-aos="fade-right">
                    <h2>تیم برسا</h2>
                    <p>
                        همیشه در برسا نوین رای، از تیم برسا به عنوان یک خانواده یاد می‌شود. خانواده‌ای حرفه‌ای، آموزش
                        دیده و دوست‌داشتنی که در کنار یکدیگر به دستاوردهای بی‌نظیری رسیدیم. دلیل رسیدن به این دستاوردها
                        این است که در تیم برسا، دانش در اختیار عده‌ای محدود نیست. اینجا ما فعال هستیم، تلاش می‌کنیم، به
                        جزئیات کار و به همدیگر اهمیت ویژه‌ای می‌دهیم.
                    </p>
                    <p>
                        اگر شما هم فکر می‌کنید می‌توانید با تخصص و دانش خود به خانواده برسا کمک کنید، صندلی شما در
                        مجموعه ما محفوظ است. همین حالا به صفحه همکاری با برسا مراجعه کنید، پوزیشن‌های استخدامی مورد نیاز
                        را بررسی کرده و رزومه خود را برای ما ارسال کنید.
                    </p>
                    <div class="flex items-center justify-end mt-6">
                        <x-links.link-hollow href="/cooperation" text="فرصت‌های شغلی"/>
                    </div>
                </div>
            </div>
        </section>
        {{--GOAL--}}
        <section class="flex items-center min-h-screen-1/2 mb-12 lg:mb-36">
            <div class="grid md:grid-cols-2 lg:grid-cols-2 gap-6 min-h-screen-1/2 items-center inner-container">
                <div class="self-center " data-aos="fade-left">

                <h2 class="">
                        چشم‌انداز و اهداف
                    </h2>
                    <p>
                        هدف ما در برسا نوین رای، شفاف است. ما به عقیده این هستیم که موفقیت برای ما زمانی رخ می‌دهد که به
                        طور
                        کامل دغدغه‌ها و نیازهای مشتریان خود را درک کرده و راهکارهای مورد نیاز آنها را به آنها ارائه
                        دهیم. تا
                        کنون، با توجه به این نگرش، بیش از 90 محصول متنوع را به بازار عرضه کرده‌ایم که همگی با توجه به
                        نیازها و
                        شرایط مشتریان طراحی و تولید شده‌اند.
                    </p>
                    <p>
                        چشم‌انداز ما در برسا نوین رای، به دست آوردن روش‌های چابک‌تر و پویاتر در حوزه مدیریت فرآیندها و
                        توسعه
                        نرم‌افزارهای سازمانی نسبت به متدولوژی‌های سنتی مانند
                        <abbr title="Rational Unified Process">RUP</abbr>

                        است. با تکیه بر عملکرد برجسته و تلاش
                        پرشور تیم
                        بزرگ برسا، مطمئنیم که به زودی این رویای ما به واقعیت تبدیل خواهد شد و دستاوردهای بزرگی را برای
                        سازمان و
                        مشتریانمان به ارمغان خواهیم آورد.
                    </p>
                </div>
                <div class="">
                    <div class="relative grid lg:grid-cols-1">
                        <div>
                            <img src="{{'/uploads/images/pages/barsa-crew-3.jpg'}}"
                                 alt="چشم‌انداز و اهداف برسا نوین رای"  id="office1"
                                 width="400" height="400" class="mx-auto md:me-1 shadow-lg relative rounded-lg"
                                 loading="lazy" fetchPriority="low" decoding="async"
                                 data-aos="fade-left">

                            <i class="tkicon circle-texture fill-gray-300 absolute -z-10 -end-6 -top-8 hidden md:block"
                               view-box="0 0 67 67" size="67"></i>
                        </div>
                        <div class="hidden lg:block lg:absolute top-1/2 -end-1/3 xl:end-1/3">
                            <img src="{{'/uploads/images/pages/office.jpg'}}" alt="درباره شرکت برسا" id="office2"
                                 width="300" height="300" loading="lazy" fetchPriority="low" decoding="async"
                                 class="border-2 border-slate-200  lg:shadow z-10 relative rounded-lg"
                                 data-aos="fade-right"  data-aos-anchor="#office1">

                            <i class="tkicon circle-texture fill-gray-300  absolute z-0 -start-6 -bottom-6 hidden md:block"
                               view-box="0 0 67 67" size="67"></i>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{--Solutions--}}
        <section class="mb-24 inner-container">
            <div class="flex flex-col justify-center">
                <div class="">
                    <i class="tkicon gears fill-none stroke-primary-950 dark:stroke-primary-300" size="52"></i>
                    <h2 class="text-center">
                        خدمات برسا نوین رای
                    </h2>
                    <p class="">
                        مهمترین و بزرگترین دستاورد خانواده برسا در طی این سال‌ها، "سیستم‌ساز" برسا است. برسا نوین رای با
                        افتخار اولین سازنده پلتفرم "سیستم‌ساز" در ایران است.
                        <a href="/barsa-system-builder/what-is-system-maker" title="نگاه کلی به سیستم ساز برسا"> سیستم‌ساز </a>
                        یک پلتفرم قدرتمند است که به شما
                        امکان می‌دهد که با حداقل کد‌نویسی ، نرم‌افزارهای سازمانی یکپارچه ایجاد کنید.
                    </p>

                    <p>
                        وجود پلتفرم سیستم‌ساز، راهکارهای متعدد و بی‌نظیری برای حوزه‌های مختلف سازمانی طراحی شده است که
                        شامل نرم‌افزارهای کاربردی برای شرکت‌ها و سازمان‌هاست. این نرم‌افزارها به طور کامل در جهت رفع
                        نیاز شما قابلیت شخصی‌سازی دارند.
                    </p>
                </div>

                {{--Solution--}}
                <div class="mx-auto mb-6 mt-12 w-full">
                    <ul class="grid gap-12 sm:grid-cols-2 xl:grid-cols-3">
                        <li class="border border-slate-200 rounded-lg shadow px-3">
                            <figure class="mx-auto">
                                    <div class="inline-block p-3 rounded-lg bg-primary-950 h-1/2 -mt-9">
                                        <img src="/uploads/images/software/platform/system-maker-icon.svg"
                                             alt="سیستم ساز {{config('app.name')}}"
                                             width="55" height="55" loading="lazy" fetchPriority="low"
                                             decoding="sync">
                                    </div>
                                <figcaption class="font-bold">
                                    <a href="/barsa-system-builder/what-is-system-maker" class="font-bold text-lg">
                                        سیستم ساز
                                    </a>
                                </figcaption>
                            </figure>
                            <div class="flex items-center justify-end pb-6">
                                <x-links.link-hollow href="/barsa-system-builder/what-is-system-maker" :title="__('visit :title',['title'=>'سیستم ساز'])" :text="__('see this :title' ,['title'=>'سیستم ساز'])"/>

                            </div>
                        </li>
                        @foreach(\Modules\System\Models\Solution::all() as $solution)
                            <li class="border border-slate-200 rounded-lg shadow px-3">
                                <figure class="mx-auto">
                                    @if($solution->icon)
                                        <div class="inline-block p-3 rounded-lg bg-primary-950 h-1/2 -mt-9">
                                            <img src="{{$solution->icon}}"
                                                 alt="{{$solution->title}} {{config('app.name')}}"
                                                 width="55" height="55" loading="lazy" fetchPriority="low"
                                                 decoding="sync">
                                        </div>
                                    @endif
                                    <figcaption class="font-bold">
                                        <a href="{{$solution->path()}}" class="font-bold text-lg">
                                            {{$solution->title}}
                                        </a>
                                    </figcaption>
                                </figure>
                               @if($solution->excerpt)
                                    <p>
                                        {{$solution->excerpt}}
                                    </p>
                               @endif

                                <div class="flex items-center justify-end pb-6">

                                    <x-links.link-hollow :href="$solution->path()" :title="__('visit :title',['title'=>$solution->title])" :text="__('see this :title' ,['title'=>__('solution')])"/>

                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </section>

        {{--CUSTOMERS--}}
        <section class="mb-24 inner-container">
            <h3 class="text-center mb-12">
                {{__('customers')}}
            </h3>
            @if(\Modules\Customer\Models\Customer::class)
                <ul class="grid gap-12 md:grid-cols-2 lg:grid-cols-3">
                    @foreach(\Modules\Customer\Models\Customer::query()->inRandomOrder()->take(9)->get() as $customer)
                        <li>
                            <x-box>
                                <figure class="text-center">
                                    <img src="{{$customer->icon}}" alt="{{$customer->title}}" loading="lazy"
                                         fetchpriority="low" decoding="async"
                                         class="mx-auto" height="75" width="75">
                                    <figcaption>
                                <span class="h4">
                                    {{$customer->title}}
                                </span>
                                    </figcaption>
                                </figure>
                            </x-box>
                        </li>
                    @endforeach
                </ul>
            @endif
            <div class="text-center mt-6">
            <a href="{{route('customers.index')}}" class="text-center text-secondary-700 mx-auto">{{__('all :title',['title'=>__('customers')])}}</a>
            </div>
        </section>


    </main>


</x-client-layout>
