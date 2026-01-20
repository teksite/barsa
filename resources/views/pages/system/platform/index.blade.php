@php
    $featuresList=[
        ['title'=>'BPMS' ,'description'=>' ایجاد و توسعه فرآیندهای سازمانی دلخواه','image'=>'/uploads/images/software/platform/bpms-system-builder-over.png'],
        ['title'=>'Security' ,'description'=>'استفاده از متدهای پیشرفته','image'=>'/uploads/images/software/platform/security-system-builder.png'],
        ['title'=>' Custom UI' ,'description'=>' طراحی UI با توجه به نیاز و سلیقه سازمان','image'=>'/uploads/images/software/platform/ui-system-builder.png'],
        ['title'=>'PWA' ,'description'=>'قابل اجرا روی انواع سیستم عامل ها','image'=>'/uploads/images/software/platform/pwa-system-builder.png'],
    ]
@endphp
<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.pages.edit',$page)}}</x-slot>

    <main>
        <header class="min-h-screen-1/3 h-72 flex items-center justify-center relative w-full overflow-hidden">
            <svg aria-hidden="true" class="spiralCircle absolute inset-0 w-screen -z-10" width="100vw" height="2042"
                 viewBox="0 0 894 2042" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle class="stroke-zinc-300" cx="50%" cy="80" r="360" style="--x:1"></circle>
                <circle class="stroke-zinc-300" cx="50%" cy="80" r="432" style="--x:2"></circle>
                <circle class="stroke-zinc-300" cx="50%" cy="80" r="518" style="--x:3"></circle>
                <circle class="stroke-zinc-300" cx="50%" cy="80" r="621" style="--x:4"></circle>
                <circle class="stroke-zinc-300" cx="50%" cy="80" r="745" style="--x:5"></circle>
                <circle class="stroke-zinc-300" cx="50%" cy="80" r="894" style="--x:6"></circle>
            </svg>
            <div>
                <h1 class="text-center">
                    نرم افزار سیستم ساز برسا
                </h1>
                <p class="text-center text-base font-bold">
                    نرم افزار سیستم ساز، اولین پلتفرم کم کد + BPMS ایرانی با قابلیت تولید انواع نرم افزار سازمانی
                </p>
            </div>
        </header>


        <section class="inner-container">
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-12 items-center my-12  py-12">
                <div>
                    <h2 class="lg:text-5xl">
                        پلتفرم بومی طراحی و توسعه سیستم اطلاعاتی
                    </h2>
                    <p class="text-base">
                        اولین و تنها پلتفرم و نرم افزار سیستم ساز جهت طراحی انواع سیستم‌های اطلاعاتی و سازمانی بصورت کم یا بدون کد
                    </p>
                    <div class="flex flex-col md:flex-row items-center justify-start gap-6 mt-6">
                        <x-link.solid size="md" href="/barsa-system-builder/what-is-system-maker" title="سیستم ساز">
                            سیستم ساز
                        </x-link.solid>
                        <x-link.outline size="md" href="/barsa-system-builder/trial-download"
                                        title="دانلود نسخه آموزشی سیستم">نسخه آموزشی سیستم ساز
                        </x-link.outline>
                    </div>
                </div>
                <div class="lg:col-span-2">
                    <img src="/uploads/images/software/platform/system-builder-overview.png" class="w-full h-auto"
                         width="900" height="600" alt="نمای کلی از سیستم ساز" decoding="async" fetchpriority="low"
                         loading="lazy">
                </div>
            </div>
        </section>

        <section class="py-12 my-12 inner-container">
            <div>
                <h2>
                    پلتفرم بومی طراحی و توسعه سیستم اطلاعاتی
                </h2>
                <div x-data="{  tabSelected: 1,  tabId: $id('tabs'),
                    tabButtonClicked(tabButton){
                        this.tabSelected = tabButton.id.replace(this.tabId + '-', '');
                        this.tabRepositionMarker(tabButton);
                    },
                    tabRepositionMarker(tabButton){
                        this.$refs.tabMarker.style.width=tabButton.offsetWidth + 'px';
                        this.$refs.tabMarker.style.height=tabButton.offsetHeight + 'px';
                        this.$refs.tabMarker.style.top=tabButton.offsetTop + 'px';
                    },
                    tabContentActive(tabContent){
                        return this.tabSelected == tabContent.id.replace(this.tabId + '-content-', '');
                    },
                    tabButtonActive(tabContent){
                        const tabId = tabContent.id.split('-').slice(-1);
                        return this.tabSelected == tabId;
                    }
                    }" role="tablist" x-init="tabRepositionMarker($refs.tabButtons.firstElementChild);"
                     class="relative w-full flex flex-col md:flex-row items-center">


                    <div x-ref="tabButtons"
                         class="relative w-full md:w-2/5 bg-white rounded-lg select-none flex md:flex-col flex-wrap">
                        @foreach($featuresList as $feature)
                            <div :id="$id(tabId)" @click="tabButtonClicked($el);" role="tab"
                                 :class="{ 'bg-gray-100 text-zinc-700' : tabButtonActive($el) }"
                                 class="relative z-20 w-full p-3 text-sm font-medium transition-all rounded-md cursor-pointer whitespace-nowrap text-start border border-zinc-300 stroke-zinc-300">
                                <h3>
                                    {{$feature['title']}}
                                </h3>
                                <p>
                                    {{$feature['description']}}
                                </p>
                            </div>

                        @endforeach
                        <div x-ref="tabMarker" class="absolute left-0 z-10 w-1/3 h-full duration-300 ease-out" x-cloak>
                            <div class="w-full h-full bg-zinc-100 rounded-md shadow-sm"></div>
                        </div>
                    </div>
                    <div class="relative  w-full">
                        @foreach($featuresList as $feature)
                            <div :id="$id(tabId + '-content')" x-show="tabContentActive($el)" class="relative" x-cloak>
                                <img src="{{$feature['image']}}" alt="{{$feature['title']}} در سیستم ساز"
                                     class=" me-0 ms-auto" width="600" height="600" loading="lazy" fetchpriority="low"
                                     decoding="async">
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>
        </section>

        <div class="bg-slate-200 mt-12 py-12">
            <div class="inner-container my-12 ">
                <div class="grid lg:grid-cols-3 gap-6">
                    <section>
                        <div class="flex items-center gap-3">
                            <span class="bg-green-950 p-3 rounded-full">
                                <i class="tkicon stroke-white fill-none " data-icon="iran-border" size="32"></i>
                            </span>
                            <h3 class="!mb-0">
                                100% بومی
                            </h3>
                        </div>

                        <p>
                            سیستم ساز برسا با همکاری جمعی از متخصصین حوزه فناوری و برنامه نویسی طراحی و توسعه یافته است
                        </p>
                    </section>
                    <section>
                        <div class="flex items-center gap-3">
                           <span class="bg-blue-950 p-3 rounded-full">
                                  <i class="tkicon stroke-white fill-none " data-icon="gears" size="32"></i>
                           </span>
                            <h3 class="!mb-0">
                                قابل توسعه
                            </h3>

                        </div>
                        <p>
                            با استفاده از خود سیستم ساز می توان سیستم ساز را توسعه داد و نرم افزارهای سازمانی تولید کرد
                        </p>

                    </section>
                    <section>
                        <div class="flex items-center gap-3">
                            <span class="bg-red-950 p-3 rounded-full">
                            <i class="tkicon stroke-white fill-none " size="32" data-icon="code"></i>
                            </span>
                            <h3 class="!mb-0">
                                کم - بدون کد
                            </h3>
                        </div>
                        <p>
                            طراحی توسط سیستم ساز اغلب بصورت کلیک و درگ است و نیازی به نوشتن کد نیست
                        </p>

                    </section>

                </div>
            </div>

        </div>
        <div class="bg-slate-50 py-24">
            <x-software.demo :pageTitle="$page->title"/>
        </div>
        <section class="inner-container py-12 my-12 i">
            <div>
                <h2 class="text-center">
                    طراحی انواع نرم افزار و راهکارهای سازمانی
                </h2>
                <p class="text-center">
                    با سیستم ساز با کمترین کد نرم افزار سازمانی مورد نیاز را طراحی و توسعه دهید با سیستم ساز با کمترین
                    کد نرم افزار سازمانی مورد نیاز را طراحی و توسعه دهید با سیستم ساز با کمترین کد نرم افزار سازمانی
                    مورد نیاز را طراحی و توسعه دهید
                </p>
                <ul class="mt-12 flex flex-col md:flex-row flex-wrap  gap-6 items-center justify-center">
                    @foreach(\Lareon\Modules\System\App\Models\Solution::all() as $solution)
                        <li class="sm:w-1/2 md:w-1/3 lg:w-1/4 xl:w-1/5">
                            <a href="{{$solution->path()}}">
                                <figure class="text-center">
                                    <img src="{{$solution->icon}}" alt="{{$solution->title}}" width="75" height="75"
                                         decoding="async" fetchpriority="low" loading="lazy"
                                         class="mx-auto rounded bg-red-950 p-3">
                                    <figcaption class="text-center">
                                        {{$solution->title}}
                                    </figcaption>
                                </figure>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    </main>

</x-client-layout>
