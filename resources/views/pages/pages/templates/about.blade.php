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

        <x-banner.big :title="$page->title" :image="$page->banner" :breadcrumb="$page->breadcrumb()"/>

        <section class="md:mt-24 mb-3 md:mb-24">
            <div class="grid lg:grid-cols-3 gap-6 py-24 inner-container">
                <div class="lg:col-span-2 order-2 lg:order-1">
                   {!! $page->body !!}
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
                        <li>
                            <div>
                                <img src="{{$certificate->featured_image}}" alt="{{$certificate->title}}" loading="lazy" decoding="async" fetchpriority="low" width="300" height="150" class="w-full h-auto">
                            </div>
                        </li>
                    @endforeach

                </ul>

                <div class="mt-6 flex items-start justify-center">
                    <x-link.solid href="/certificats" text="مجوز و تقدیرنامه‌های برسا"/>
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

                            <i class="tkicon fill-gray-200 absolute -z-10 -start-6 -top-8 hidden md:block"
                               data-icon="circle-texture" size="67"></i>

                        </div>
                        <div class="hidden lg:block lg:absolute top-1/2 -start-1/3 xl:start-1/3">
                            <img src="{{'/uploads/images/pages/barsa-crew-2.jpg'}}"
                                 alt="درباره برسا نوین رای"  id="team2"
                                 width="300" height="300" loading="lazy" fetchPriority="low" decoding="async"
                                 class="border-2 border-slate-200  lg:shadow z-10 relative rounded-lg"
                                 data-aos="fade-right" data-aos-anchor="#team1">
                            <i class="tkicon fill-gray-200  absolute z-0 -end-6 -bottom-6 hidden md:block"
                               data-icon="circle-texture" size="67"></i>
                        </div>
                    </div>
                </div>
                <div class="self-center order-1 md:order-2 " data-aos="fade-right">
                    @isset($extra['team']['title'])
                        <h2>{{$extra['team']['title']}}</h2>
                    @endisset
                    {!! $extra['team']['body'] ?? '' !!}
                    <div class="flex items-center justify-end mt-6">
                        <x-link.hollow href="/cooperation" text="فرصت‌های شغلی"/>
                    </div>
                </div>
            </div>
        </section>
        {{--GOAL--}}
        <section class="flex items-center min-h-screen-1/2 mb-12 lg:mb-36">
            <div class="grid md:grid-cols-2 lg:grid-cols-2 gap-6 min-h-screen-1/2 items-center inner-container">
                <div class="self-center " data-aos="fade-left">
                    @isset($extra['goal']['title'])
                        <h2>{{$extra['goal']['title']}}</h2>
                    @endisset
                    {!! $extra['goal']['body'] ?? '' !!}
                </div>
                <div class="">
                    <div class="relative grid lg:grid-cols-1">
                        <div>
                            <img src="{{'/uploads/images/pages/barsa-crew-3.jpg'}}"
                                 alt="چشم‌انداز و اهداف برسا نوین رای"  id="office1"
                                 width="400" height="400" class="mx-auto md:me-1 shadow-lg relative rounded-lg"
                                 loading="lazy" fetchPriority="low" decoding="async"
                                 data-aos="fade-left">

                            <i class="tkicon fill-gray-200 absolute -z-10 -end-6 -top-8 hidden md:block"
                               data-icon="circle-texture" size="67"></i>
                        </div>
                        <div class="hidden lg:block lg:absolute top-1/2 -end-1/3 xl:end-1/3">
                            <img src="{{'/uploads/images/pages/office.jpg'}}" alt="درباره شرکت برسا" id="office2"
                                 width="300" height="300" loading="lazy" fetchPriority="low" decoding="async"
                                 class="border-2 border-slate-200  lg:shadow z-10 relative rounded-lg"
                                 data-aos="fade-right"  data-aos-anchor="#office1">

                            <i class="tkicon fill-gray-300  absolute z-0 -start-6 -bottom-6 hidden md:block"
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
                    <i class="tkicon fill-none stroke-primary-950 mx-auto" data-icon="gears" size="52"></i>
                    <h2 class="text-center">
                        خدمات برسا نوین رای
                    </h2>
                    <p class="">
                        مهمترین و بزرگترین دستاورد خانواده برسا در طی این سال‌ها، "سیستم‌ساز" برسا است. برسا نوین رای با
                        افتخار اولین سازنده پلتفرم "سیستم‌ساز" در ایران است.
                        <a href="/barsa-system-builder/what-is-system-maker" title="نگاه کلی به سیستم ساز برسا" target="_blank"> سیستم‌ساز </a>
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
                <div class="mx-auto mb-6 mt-12 w-full border border-slate-200 rounded-xl p-12">
                    <ul class="grid gap-12 sm:grid-cols-2 xl:grid-cols-3">
                        <li class="gap-6 h-full">
                            <div class="flex items-center gap-6">
                                <div class="inline-block p-3 rounded-lg bg-primary-950">
                                    <img src="/uploads/images/software/platform/system-maker-icon.svg" alt="{{__('system builder')}} {{__(config('app.name'))}}"
                                         width="55" height="55" loading="lazy" fetchPriority="low" decoding="sync">
                                </div>

                                <span  class="font-bold text-lg p">
                                    سیستم ساز
                                </span>
                            </div>
                            <x-link.hollow href="/barsa-system-builder/what-is-system-maker" class=" block w-full mt-6" :title="__('visit :title',['title'=>__('system builder')])" :text="__('visit')"/>
                        </li>
                        @foreach(\Modules\System\Models\Solution::all() as $solution)
                            <li class="gap-6 h-full">
                                      <div class="flex items-center gap-6">
                                          <div class="inline-block p-3 rounded-lg bg-primary-950">
                                              <img src="{{$solution->icon}}" alt="{{$solution->title}} {{__(config('app.name'))}}"
                                                   width="55" height="55" loading="lazy" fetchPriority="low" decoding="sync">
                                          </div>

                                          <span  class="font-bold text-lg p">
                                              {{$solution->title}}
                                          </span>
                                      </div>
                                      <x-link.hollow :href="$solution->path()" class=" block w-full mt-6" :title="__('visit :title',['title'=>$solution->title])" :text="__('visit')"/>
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
                                         fetchpriority="low" decoding="async" class="mx-auto" height="75" width="75">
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
            <a href="{{route('customers.index')}}" class="text-center link-secondary mx-auto">{{__('all :title',['title'=>__('customers')])}}</a>
            </div>
        </section>


    </main>


</x-client-layout>
