<x-client-layout :seo="$seo">
@php
        $benefits=[
    [
    'title'=>'ساعات کاری منعطف',
    'image'=>'/uploads/images/pages/clock-icon.png'
    ],
    [
    'title'=>'بیمه تکمیلی',
    'image'=>'/uploads/images/pages/insurance-icon.png'
    ],
    [
    'title'=>'جشن‌های تولد و مناسبتی',
    'image'=>'/uploads/images/pages/party-icon.png'
    ],
    [
    'title'=>'هدایای مناسبتی',
    'image'=>'/uploads/images/pages/gift-icon.png'
    ],
    [
    'title'=>'برنامه‌های آموزشی',
    'image'=>'/uploads/images/pages/education-icon.png'
    ],[
    'title'=>'سفر‌های گروهی',
    'image'=>'/uploads/images/pages/travel-icon.png'
    ],
    [
    'title'=>'وام دوره‌ای',
    'image'=>'/uploads/images/pages/loan-icon.png'
    ],
    [
    'title'=>'پذیرش امریه ساربازی',
    'image'=>'/uploads/images/pages/soldiers-icon.png'
    ],
        ];
    @endphp
    <x-slot name="editAddressPage">{{route('admin.pages.edit',$page)}}</x-slot>

    <main id="page-content" class="aim-page">
        <section class="my-24 inner-container ">
            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    <span class="font-bold text-center block h2">
                        جای شما در خانواده برسا خالی است...
                    </span>
                    <p class="text-center">
                        استخدام در
                        <a href="/about-barsa" title="مشاهده توضیحات درباره برسا نوین رای"> شرکت برسا نوین</a>
                        رای یک فرصت بزرگ برای شروع یک مسیر
                        حرفه‌ای و موفق است. برسا نوین رای، یکی از شرکت‌های پیشرو در زمینه فناوری اطلاعات است که به دنبال
                        جذب نیروهای متخصص و بااستعداد می‌باشد. وجود تنوع فرصت‌های شغلی باعث ایجاد بستری برای پیشرفت و
                        ارتقا افراد شده است.
                    </p>
                    <p class="text-center">
                        همکاری در برسا به شما این امکان را
                        می‌دهد که توانمندی‌های خود را در زمینه‌های مختلف مانند توسعه نرم‌افزار، طراحی وب، مدیریت پروژه و
                        تحلیل داده گسترش دهید. همکاری با برسا می‌تواند به شما فرصتی برای یادگیری و به اشتراک‌گذاری دانش
                        بیشتر بدهد.
                    </p>
                    <p class="text-center">
                        اگر فکر می‌کنید تخصص شما می‌تواند به برسا
                        کمک کند که خدمات و محصولاتی لایق مشتریان عزیزمان ارائه دهیم، همین حالا رزومه خود را برای ما
                        ارسال کنید.
                    </p>
                </div>
                <div>
                    <video width="900" height="506" src="https://barsasoft.com/wp-content/uploads/2022/08/Intro-Seminar-Egiov-1.m4v" preload
                           controls poster="{{$page->featured_image}}" class="border-2 border-slate-200 rounded shadow">
                    </video>
                </div>
            </div>

            @if(isset($benefits) && count($benefits))
                <div class="my-24">
                    <ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                        @foreach($benefits as  $benefit)
                            <li>
                                <x-box class="bg-gray-100 dark:bg-slate-600" data-aos="zoom-in"  data-aos-delay="{{300 * $loop->iteration}}" data-aos-anchor-placement="top-bottom">
                                    <figure class="text-center font-bold text-sm">
                                        <img src="{{$benefit['image']}}" alt="{{$benefit['title']}}"
                                             width="100" height="100" loading="lazy" fetchPriority="low"
                                             decoding="async" class="mb-3 mx-auto">
                                        <figcaption class="p !text-center mx-auto">
                                            {{$benefit['title']}}
                                        </figcaption>
                                    </figure>
                                </x-box>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mt-12">
                <h3 class="text-center">
                    {{__('available job opportunities')}}
                </h3>
                <x-opportunities.items :instance="cache()->get('jobOpportunities') ?? \Modules\Employment\Models\OccupationOpportunity::all()"/>
            </div>
            <hr class="my-12">
            <div class="">
                <p>
                    در صورت داشتن هرگونه سؤال در خصوص استدام و همکاری در برسا نوین رای می‌توانید از طریق راه‌های زیر با
                    ما تماس بگیرید.
                </p>
                <nav class="flex flex-col md:flex-row gap-6">
                    <a href="mailto:hr@barsasoft.com" class="regular flex gap-3 item justify-center p-3 rounded-lg">
                        <i class="tkicon email fill-none"></i>
                        hr@barsasoft.com
                    </a>
                    <a href="mailto:hr@barsasoft.com" class="regular flex gap-3 item justify-center p-3 rounded-lg">
                        <i class="tkicon phone fill-none"></i>
                        021-43000090 (داخلی 101)
                    </a>

                </nav>

            </div>
        </section>
    </main>


</x-client-layout>
