<x-client-layout :seo="$seo">
    @php
        $features=[
            ['title'=>__('customers') ,'prefix'=>"+" ,"data-count-start"=>"0" ,"data-count-end"=>"700", "data-count-speed"=>"1000"],
            ['title'=>__('experience') ,'prefix'=>"+" ,"data-count-start"=>"0" ,"data-count-end"=>\Carbon\Carbon::now()->year - 2007, "data-count-speed"=>"1000"],
            ['title'=>__('software') ,'prefix'=>"+" ,"data-count-start"=>"0" ,"data-count-end"=>"90", "data-count-speed"=>"1000"],
            ['title'=>__('colleagues') ,'prefix'=>"+" ,"data-count-start"=>"0" ,"data-count-end"=>"25", "data-count-speed"=>"1000"],
];

$certificates=\Lareon\Modules\Certificate\App\Models\Certificate::query()->whereIn('id',[1,3,4,9])->select(['id','title','featured_image'])->get()
    @endphp

    <x-slot name="editAddressPage">{{route('admin.pages.edit',$page)}}</x-slot>

    <main id="page-content" class="about-page">
        <x-banner.big :title="$page->title" :image="$page->banner" :breadcrumb="$page->breadcrumb()"/>

        <section class="my-24 lg:my-36 inner-container">
            <div class="grid lg:grid-cols-3 gap-12">
                <div class="lg:col-span-2 order-2 lg:order-1"  data-sr="fade-up" data-sr-delay="500" data-sr-distance="50px">
                    {!! $page->body !!}
                </div>
                <div class="self-center order-1 lg:order-2">
                    <figure class="text-center">
                        <img src="{{'/uploads/images/pages/logo-animation.svg'}}"
                             alt="{{__(config('app.name'))}}"
                             width="682" height="512" loading="lazy" fetchPriority="high" decoding="sync"
                             type="image/svg+xml" class="w-1/2 sm:w-1/3 lg:w-2/3 h-auto mx-auto">
                        <figcaption class="font-bold text-main_color uppercase text-2xl">
                            {{config('app.name')}}
                        </figcaption>
                    </figure>
                </div>
            </div>
        </section>

        <div class="bg-zinc-900/75 w-full h-full bg-no-repeat bg-cover bg-center bg-fixed bg_step-upper">
            <div class="bg-radial from-black/75 to-black/90 py-24">
                <div class="min-h-screen-1/2 flex flex-col items-center justify-center ">
                        <span class="text-white text-3xl  font-bold text-center my-element">
                           {{__('one step ahead')}}
                        </span>
                    <hr class="mx-auto my-12 w-1/2 border-slate-300">
                    <ul class="grid gap-12 grid-cols-2 md:grid-cols-4 text-white justify-center inner-container text-xl lg:text-3xl">
                        @foreach($features as $feature)
                            <li class="border border-second_color rounded-lg ">
                                <x-counter :title="__($feature['title'])" :prefix="$feature['prefix'] ?? '+'"
                                           :start="$feature['data-count-start'] ?? 0"
                                           :end="$feature['data-count-end'] ?? 100"
                                           :speed="$feature['data-count-speed'] ?? 1000"
                                           class="text-zinc-50 aspect-square bg-gradient-to-bl from-zinc-950/80 to-white/5 backdrop-blur flex flex-col justify-center items-center gap-9 text-2xl"/>
                            </li>
                        @endforeach
                    </ul>

                </div>
            </div>
        </div>

        <div class="my-24">
            <div class="inner-container">
                <p class="md:text-center mb-12">
                    در طول این سال‌ها، عملکرد برسا نوین رای مورد ارزیابی‌های دقیق مراجع ذی‌صلاح قرار گرفته و تیم برسا
                    موفق
                    به اخذ مجوزها، گواهینامه‌ها و تقدیرنامه‌های متعددی شده است. از شما دعوت می‌کنیم برای بررسی میزان
                    اعتبار،
                    امنیت و موفقیت برسا، حتما روی دکمه زیر کلیک کرده و مجوزها و گواهینامه‌های ما را بررسی کنید.
                </p>
                <ul class="grid gap-6 grid-cols-2 lg:grid-cols-4 mb-12">
                    @foreach($certificates as $certificate)
                        <li class="bordering p-1 rounded">
                            <img src="{{$certificate->featured_image}}" alt="{{$certificate->title}}" loading="lazy"
                                 decoding="async" fetchpriority="low" width="300" height="150"
                                 class="w-full h-auto">
                        </li>
                    @endforeach

                </ul>
                <div class="mt-6 flex items-start justify-center">
                    <x-link.solid size="md" href="/certificats">
                        مجوز و تقدیرنامه‌های برسا
                    </x-link.solid>
                </div>
            </div>
        </div>

        {{--TEAM--}}
        <section class="flex items-center min-h-screen-1/2 mb-12 lg:mb-36">
            <div class="grid md:grid-cols-2 lg:grid-cols-2 gap-6 min-h-screen-1/2 items-center inner-container">
                <div class="order-2 md:order-1">
                    <div class="relative grid lg:grid-cols-1">
                        <div>
                            <img src="{{'/uploads/images/pages/barsa-crew.jpg'}}"
                                 alt="{{$extra['team']['title'] ?? __(config('app.name') . ' - ' . __('team'))}}"
                                 width="400" height="400" class="mx-auto md:mx-1 shadow-lg relative rounded-lg"
                                 loading="lazy" fetchPriority="low" decoding="async" id="team1">

                            <i class="tkicon !fill-zinc-300 !stroke-none absolute -z-10 -start-6 -top-8 hidden md:block"
                               data-icon="circle-texture" size="67"></i>

                        </div>
                        <div class="hidden lg:block lg:absolute top-1/2 -start-1/3 xl:start-1/3">
                            <img src="{{'/uploads/images/pages/barsa-crew-2.jpg'}}"
                                 alt="{{__('about :title',['title'=>__(config('app.name'))])}}" id="team2"
                                 width="300" height="300" loading="lazy" fetchPriority="low" decoding="async"
                                 class="border-2 border-slate-200  lg:shadow z-10 relative rounded-lg"
                            >
                            <i class="tkicon !fill-zinc-300 !stroke-none absolute z-0 -end-6 -bottom-6 hidden md:block"
                               data-icon="circle-texture" size="67"></i>
                        </div>
                    </div>
                </div>
                <div class="self-center order-1 md:order-2 ">

                    @isset($extra['team'])
                        @isset($extra['team']['title'])
                            <h2>{{$extra['team']['title']}}</h2>
                        @endisset
                        {!! $extra['team']['content'] ?? '' !!}
                        @isset($extra['team']['link_title'] , $extra['team']['link_url'] )
                            <div class="flex items-center justify-end mt-6">
                                <x-link.outline size="md" href="{{$extra['team']['link_url']}}" size="md">
                                    {{$extra['team']['link_title']}}
                                </x-link.outline>
                            </div>
                        @endisset
                    @endisset
                </div>
            </div>
        </section>
        {{--GOAL--}}
        <section class="flex items-center min-h-screen-1/2 mb-12 lg:mb-36">
            <div class="grid md:grid-cols-2 lg:grid-cols-2 gap-6 min-h-screen-1/2 items-center inner-container">
                <div class="self-center ">
                    @isset($extra['goal'])
                        @isset($extra['goal']['title'])
                            <h2>{{$extra['goal']['title']}}</h2>
                        @endisset
                        {!! $extra['goal']['content'] ?? '' !!}
                        @isset($extra['goal']['link_title'] , $extra['goal']['link_url'] )
                            <div class="flex items-center justify-end mt-6">
                                <x-link.outline size="md" href="{{$extra['goal']['link_url']}}" size="md">
                                    {{$extra['goal']['link_title']}}
                                </x-link.outline>
                            </div>
                        @endisset
                    @endisset
                </div>
                <div class="">
                    <div class="relative grid lg:grid-cols-1">
                        <div>
                            <img src="{{'/uploads/images/pages/barsa-crew-3.jpg'}}"
                                 alt="{{$extra['goal']['title'] ?? __(config('app.name') .'-'.__('goal'))}}"
                                 id="office1"
                                 width="400" height="400" class="mx-auto md:me-1 shadow-lg relative rounded-lg"
                                 loading="lazy" fetchPriority="low" decoding="async">

                            <i class="tkicon !fill-zinc-300 !stroke-none absolute -z-10 -end-6 -top-8 hidden md:block"
                               data-icon="circle-texture" size="67"></i>
                        </div>
                        <div class="hidden lg:block lg:absolute top-1/2 -end-1/3 xl:end-1/3">
                            <img src="{{'/uploads/images/pages/office.jpg'}}" alt="درباره شرکت برسا" id="office2"
                                 width="300" height="300" loading="lazy" fetchPriority="low" decoding="async"
                                 class="border-2 border-slate-200  lg:shadow z-10 relative rounded-lg">

                            <i class="tkicon !fill-zinc-300 !stroke-none  absolute z-0 -start-6 -bottom-6 hidden md:block"
                               data-icon="circle-texture" size="67"></i>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{--Solutions--}}
        <section class="mb-24 inner-container">
            <div class="flex flex-col justify-center">
                <div class="">
                    <i class="tkicon stroke-main_color mx-auto" data-icon="gears" size="52"></i>
                    <h2 class="text-center">
                        خدمات برسا نوین رای
                    </h2>
                    <p class="text-center">
                        مهمترین و بزرگترین دستاورد خانواده برسا در طی این سال‌ها، "سیستم‌ساز" برسا است. برسا نوین رای با
                        افتخار اولین سازنده پلتفرم "سیستم‌ساز" در ایران است.
                        <a href="/barsa-system-builder/what-is-system-maker" title="نگاه کلی به سیستم ساز برسا"
                           target="_blank"> سیستم‌ساز </a>
                        یک پلتفرم قدرتمند است که به شما
                        امکان می‌دهد که با حداقل کد‌نویسی ، نرم‌افزارهای سازمانی یکپارچه ایجاد کنید.
                    </p>
                    <p class="text-center">
                        وجود پلتفرم سیستم‌ساز، راهکارهای متعدد و بی‌نظیری برای حوزه‌های مختلف سازمانی طراحی شده است که
                        شامل نرم‌افزارهای کاربردی برای شرکت‌ها و سازمان‌هاست. این نرم‌افزارها به طور کامل در جهت رفع
                        نیاز شما قابلیت شخصی‌سازی دارند.
                    </p>
                </div>

                {{--Solution--}}
                <div class="mx-auto mb-6 mt-12 w-full bordering rounded-xl p-12">
                    <ul class="grid gap-12 sm:grid-cols-2 xl:grid-cols-3">
                        <li class="gap-6 h-full border border-slate-200 rounded-lg p-3 hover:bg-white hover:shadow" data-sr="fade-up" data-sr-delay="100" data-sr-distance="50px">
                            <div class="flex items-center gap-6">
                                <div class="inline-block p-3 rounded-lg bg-main_color_darker">
                                    <img src="/uploads/images/software/platform/system-maker-icon.svg"
                                         alt="{{__('system builder')}} {{__(config('app.name'))}}"
                                         width="55" height="55" loading="lazy" fetchPriority="low" decoding="sync">
                                </div>

                                <span class="font-bold text-lg p">
                                    {{__('systemsaz')}}
                                </span>
                            </div>
                            <hr class="my-3 border-zinc-300">
                            <div class="flex justify-end">
                                <a href="/barsa-system-builder/what-is-system-maker"
                                   class="flex gap-1 items-center text-xs"
                                   title="{{__('visit :title',['title'=>__('systemsaz')])}}">
                                    {{__('visit')}}
                                    <i class="tkicon" data-icon="chevron-left" size="12"></i>
                                </a>
                            </div>
                        </li>
                        @foreach(\Lareon\Modules\System\App\Models\Solution::query()->select(['id' ,'slug' ,'icon' , 'title'])->get() as $solution)
                            <li class="gap-6 h-full bordering rounded-lg p-3 hover:bg-white hover:shadow" data-sr="fade-up" data-sr-delay="{{100 * $loop->iteration}}" data-sr-distance="50px">
                                <div class="flex items-center gap-6">
                                    <div class="inline-block p-3 rounded-lg bg-main_color_darker">
                                        <img src="{{$solution->icon}}"
                                             alt="{{$solution->title}} {{__(config('app.name'))}}"
                                             width="55" height="55" loading="lazy" fetchPriority="low" decoding="sync">
                                    </div>
                                    <span class="font-bold text-lg p text-start">
                                              {{$solution->title}}
                                          </span>
                                </div>
                                <hr class="my-3 border-zinc-300">
                                <div class="flex justify-end">
                                    <a href="{{$solution->path()}}" class="flex gap-1 items-center text-xs"
                                       title="{{__('visit :title',['title'=>$solution->title])}}">
                                        {{__('visit')}}
                                        <i class="tkicon" data-icon="chevron-left" size="12"></i>
                                    </a>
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
            <ul class="grid gap-12 md:grid-cols-2 lg:grid-cols-3 items-stretch">
                @foreach(\Lareon\Modules\Customer\App\Models\Customer::query()->select(['icon' ,'title' ,'featured_image'])->inRandomOrder()->take(9)->get() as $customer)
                    <li data-sr="fade" data-sr-delay="150">
                        <div class="x-box h-full">
                            <figure class="text-center">
                                <img src="{{$customer->icon ?? $customer->featured_image}}" alt="{{$customer->title}}"
                                     loading="lazy"
                                     fetchpriority="low" decoding="async" class="mx-auto" height="75" width="75">
                                <figcaption class="mt-3">
                                        <span class="h4 ">
                                            {{$customer->title}}
                                        </span>
                                </figcaption>
                            </figure>
                        </div>
                    </li>
                @endforeach
            </ul>
            <div class="text-center mt-6">
                <x-link.outline size="md" :href="route('customers.index')" class="text-center  mx-auto">
                    {{__('all :title',['title'=>__('customers')])}}
                </x-link.outline>
            </div>
        </section>


    </main>


</x-client-layout>
