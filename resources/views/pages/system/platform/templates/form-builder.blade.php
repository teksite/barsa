<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.platform.pages.edit',$page)}}</x-slot>

    <!-- header -->
    <x-banner.small :title="$page->title" :breadcrumb="$page->breadcrumb()" description="{{$page->motto}}"/>
    {{--Intro--}}
    <main id="page-content">
        <section class="inner-container my-24">
            <div class="grid gap-12 lg:grid-cols-2 mb-12 items-center border border-slate-200 rounded p-6">
                <div>
                    {!! $page->introduction !!}
                </div>
                <div>
                    <video src="/uploads/videos/form-builder-intro.mp4" width="900" height="500" loop autoplay poster="/uploads/videos/form-builder-intro.jpg" class="border-2 border-slate-200 rounded-lg shadow-lg"></video>
                </div>
            </div>
            <div class="mb-12">
                {!! $page->body !!}
            </div>
            <div class="mb-12 grid lg:grid-cols-3 gap-6">
                <div class="bg-zinc-800 rounded-lg ">
                    <div class="bg-theme-1 p-6 flex flex-col justify-between h-full">
                        <span class="text-3xl text-white block mb-6">
                        ساخت فرم با چند کلیک ساده
                        </span>
                        <p class="text-gray-400">
                            بدون نیاز به دانش برنامه‌نویسی
                        </p>
                    </div>
                </div>
                <div class="bg-zinc-800 rounded-lg ">
                    <div class="bg-theme-1 p-6 flex flex-col justify-between h-full">
                    <span class="text-3xl text-white block mb-6">
                        امکان دریافت گزارش از فرم‌ها
                    </span>
                        <p class="text-gray-400">
                            متصل به ماژول گزارش ساز
                        </p>
                    </div>
                </div>
                <div class="bg-zinc-800 rounded-lg ">
                    <div class="bg-theme-1 p-6 flex flex-col justify-between h-full">
                    <span class="text-3xl text-white block mb-6">
                        اتصال به تمام نرم افزارها

                    </span>
                        <p class="text-gray-400">
                            یکپارچگی و جامعیت در سطح سازمان
                        </p>
                    </div>
                </div>
            </div>
        </section>


        <div class="inner-container my-24">
            {{--Feilds Type--}}
            @isset($extra['dataFields'])
            <section class="grid gap-12 lg:grid-cols-2 mb-24">
                <div>
                    <h3>
                        {{$extra['dataFields']['title']}}
                    </h3>
                    <div>
                        {!! $extra['dataFields']['body'] !!}
                    </div>
                </div>
                <div>
                    @isset($extra['dataFields']['image'])
                    <img src="{{$extra['dataFields']['image']}}" width="600" height="400" class="sticky top-1" alt="{{$extra['dataFields']['title']}}" decoding="async" fetchpriority="low" loading="lazy">
                    @endisset
                </div>
            </section>
            @endisset
            {{--Buttons Type--}}
            @isset($extra['buttonEvent'])
                <section class="grid gap-12 lg:grid-cols-2 mb-24">
                    <div class="lg:order-1">
                        <h3>
                            {{$extra['buttonEvent']['title']}}
                        </h3>
                        <div>
                            {!! $extra['buttonEvent']['body'] !!}
                        </div>
                    </div>
                    <div>
                        @isset($extra['buttonEvent']['image'])
                            <img src="{{$extra['buttonEvent']['image']}}" width="600" height="400" class="sticky top-1" alt="{{$extra['buttonEvent']['title']}}" decoding="async" fetchpriority="low" loading="lazy">
                        @endisset
                    </div>
                </section>
            @endisset
            {{--Security--}}
            @isset($extra['security'])
                <section class="grid gap-12 lg:grid-cols-2 mb-24">
                    <div>
                        <h3>
                            {{$extra['security']['title']}}
                        </h3>
                        <div>
                            {!! $extra['security']['body'] !!}
                        </div>
                    </div>
                    <div>
                        @isset($extra['security']['image'])
                            <img src="{{$extra['security']['image']}}" width="600" height="400" class="sticky top-1" alt="{{$extra['security']['title']}}" decoding="async" fetchpriority="low" loading="lazy">
                        @endisset
                    </div>
                </section>
            @endisset
            {{--UI--}}
            @isset($extra['ui'])
                <section class="grid gap-12 lg:grid-cols-2 mb-24">
                    <div class="lg:order-1">
                        <h3>
                            {{$extra['ui']['title']}}
                        </h3>
                        <div>
                            {!! $extra['ui']['body'] !!}
                        </div>
                    </div>
                    <div>
                        @isset($extra['ui']['image'])
                            <img src="{{$extra['ui']['image']}}" width="600" height="400" class="sticky top-1" alt="{{$extra['ui']['title']}}" decoding="async" fetchpriority="low" loading="lazy">
                        @endisset
                    </div>
                </section>
            @endisset


        </div>

        <div class="bg-slate-50 py-24">
            {{--            <x-software.customers />--}}
            {{--            <hr class="my-24 w-3/4 mx-auto border-gray-700">--}}
            <x-software.demo />
        </div>
        {{--FAQ--}}
        @if(isset($extra['faq']) && count($extra['faq']))
            <x-faq.section :faq="$extra['faq']"/>
        @endif


    </main>


</x-client-layout>
