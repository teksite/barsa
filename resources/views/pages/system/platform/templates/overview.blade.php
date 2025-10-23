<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.platform.pages.edit',$page)}}</x-slot>

    <!-- header -->
    <header class="min-h-screen-1/2 h-screen-3/4 flex items-center justify-center bg-primary-950 bg-center bg-cover"
            style="background-image: url('{{$page->banner}}');">
        <div class="bg-no-repeat bg-center bg-cover py-24 w-full">
            <div class="inner-container grid gap-12 md:grid-cols-2 items-center">
                <div>
                    <h1 class="text-white">
                        سیستم ساز چیست؟

                    </h1>
                    <p class="!text-gray-200">
                        {{$page->motto}}"
                    </p>
                    <div class="flex items-center justify-start gap-6">
                        <x-link.solid :text="__('request demo')" href="/demo-request" title="درخواست جلسه حضوری"
                                      color="white"/>
                        <x-link.hollow text="نسخه آموزشی" href="/barsa-system-builder/trial-download"
                                       title="دانولد نسخه آموزشی" color="white"/>
                    </div>
                </div>
                <div>
                    <video src="/uploads/videos/system-builder-overview.mp4" loop muted autoplay width="616"
                           height="335" poster="/uploads/videos/system-builder-overview.jpg"
                           class="border-2 border-gray-200 rounded shadow-lg shadow-blue-950">
                    </video>
                </div>
            </div>
        </div>
    </header>
    {{--Intro--}}
    <main id="page-content">
        <div class="inner-container pt-24 mb-12">
            <div class="">
                {!! $page->introduction !!}
            </div>
            <hr class="my-12">
            <div class="block my-12 ">
                {!! $page->body !!}
            </div>
        </div>

        {{--Explanation--}}
        <section class="inner-container py-12">
            @isset($extra['lowcode'])
                <div class="grid gap-12 lg:grid-cols-2 items-center">
                    <div data-aos="fade-left" data-aos-anchor-placement="top-bottom">
                        <h2>
                            {{$extra['lowcode']['title']}}
                        </h2>
                        {!! $extra['lowcode']['body'] !!}
                        @isset($extra['lowcode']['url']['title'] , $extra['lowcode']['url']['address'])
                            <a class="link-secondary" href="{{$extra['lowcode']['url']['address']}}"
                               title="{{$extra['lowcode']['url']['title']}}">{{$extra['lowcode']['url']['title']}}</a>
                        @endisset
                    </div>
                    <div data-aos="fade-right" data-aos-anchor-placement="top-bottom">
                        <img src="{{$extra['lowcode']['image'] ?? ''}}" width="400" height="266"
                             alt="{{$extra['lowcode']['title'] ?? ''}}" class="mx-auto" loading="lazy"
                             fetchpriority="low" decoding="async">
                    </div>
                </div>
            @endisset
            @isset($extra['bpms'])
                <div class="grid gap-12 lg:grid-cols-2 items-center">
                    <div class="lg:order-2" data-aos="fade-right" data-aos-anchor-placement="top-bottom">
                        <h2>
                            {{$extra['bpms']['title']}}
                        </h2>
                        {!! $extra['bpms']['body'] !!}
                        @isset($extra['bpms']['url']['title'] , $extra['bpms']['url']['address'])
                            <a class="link-secondary" href="{{$extra['bpms']['url']['address']}}"
                               title="{{$extra['bpms']['url']['title']}}">{{$extra['bpms']['url']['title']}}</a>
                        @endisset
                    </div>
                    <div class="lg:order-1" data-aos="fade-left" data-aos-anchor-placement="top-bottom">
                        <img src="{{$extra['bpms']['image'] ?? ''}} " width="400" height="266"
                             alt="{{$extra['bpms']['title'] ?? ''}}" class="mx-auto" loading="lazy" fetchpriority="low"
                             decoding="async">
                    </div>
                </div>
            @endisset
            {{--Qaute--}}
            @if(isset($extra['quotes']['items']) && count($extra['quotes']['items']))
                <div class="lg:w-3/4 mx-auto mt-12 mb-12 flex flex-col lg:flex-row gap-12 items-start justify-center">

                    @foreach($extra['quotes']['items'] as $quote)
                        <x-reference-box logo="{{$quote['image']}}" class="w-full" linkText="{{$quote['url']['title']}}"
                                         data-aos="zoom-in" :link="$quote['url']['address'] ?? ''">
                            {!! $quote['description'] ?? '' !!}
                        </x-reference-box>
                    @endforeach
                </div>
            @endif

        </section>
        {{--STRUCTURE--}}
        <section class="inner-container mb-24">
            @isset($extra['parts'])
                @isset($extra['parts']['title'])
                    <h2 class="text-center">
                        {{$extra['parts']['title']}}
                    </h2>
                @endisset
                @isset($extra['parts']['description'])
                    {!! $extra['parts']['description'] !!}
                @endisset
                <p class="text-center">
                </p>
                <div class="my-12">
                    <ul class="grid md:grid-cols-2 xl:grid-cols-3 gap-6 p">
                        @foreach($extra['parts']['items'] as $part)
                            <li>
                                <section class="x-box h-full flex flex-col justify-between">
                                    <div>
                                        <h3 class="text-center">
                                            {{$part['title']}}
                                        </h3>
                                        <div>
                                            {!! $part['description'] ?? '' !!}
                                        </div>
                                    </div>
                                    @isset($part['url']['title'],$part['url']['address'])
                                        <div class="text-center mt-3 justify-self-end w-full">
                                            <a class="!text-secondary-600 md:inline-block mx-auto px-3 py-2 text-center w-full border border-gray-300 hover:bg-gray-100 rounded-lg"
                                               href="{{$part['url']['address']}}">
                                                {{$part['url']['title']}}
                                            </a>
                                        </div>
                                    @endisset
                                </section>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endisset
            @isset($extra['structure'])
                <section>
                    @isset($extra['structure']['title'])
                        <h3 class="text-center">
                            {{$extra['structure']['title']}}
                        </h3>
                    @endisset
                    @isset($extra['structure']['description'])
                        {!! $extra['structure']['description'] !!}
                    @endisset
                    @isset($extra['structure']['image'])
                        <img src="{{$extra['structure']['image']}}"
                             alt="{{$extra['structure']['title'] ?? 'ساختار سیستم ساز برسا نوین رای'}}"
                             width="900" height="488" loading="lazy" decoding="async" fetchpriority="low"
                             class="mx-auto"
                             data-aos="zoom-out" data-aos-anchor-placement="bottom-bottom">
                    @endisset
                    <ul class="space-y-6 p mt-6">
                        @foreach($extra['structure']['items'] as $structure)

                            <li class="flex flex-col md:flex-row items-center md:gap-6" data-aos="fade-left"
                                data-aos-delay="300">
                                <div class="px-3 py-1 rounded min-w-fit w-1/4" @style([
                                    "background-color: #fab244" =>$loop->iteration == 1 ,
                                    "background-color: #f2704c" =>$loop->iteration == 2 ,
                                    "background-color: #73ab62" =>$loop->iteration == 3 ,
                                    ])>
                                    {{$structure['title'] ?? ''}}
                                </div>
                                <div class="border border-slate-200 px-3 py-3 rounded w-full">
                                    {!! $structure['description'] ?? '' !!}
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endisset
        </section>
        <div class="bg-slate-50 py-24">
{{--            <x-software.customers />--}}
{{--            <hr class="my-24 w-3/4 mx-auto border-gray-700">--}}
            <x-software.demo />
        </div>
        {{--CATALOGUE--}}
        <section class="bg-zinc-900 mb-12">
            <div class="bg-no-repeat bg-cover bg-fixed bg-theme-4 py-24">
                <div class="grid gap-12 xl:grid-cols-2 items-center w-11/12 mx-auto">
                    <div>
                        <span class="text-slate-200  text-xl md:text-3xl font-bold mb-3 block">
                            به دنبال اطلاعات بیشتری درباره سیستم ساز می گردید؟
                        </span>
                        <p class="w-full text-slate-200 !mb-0">
                            جهت دریافت اطلاعات بیشتر می‌توانیدکاتالوگ‌های روبرو را دانلود کنید و یا یک زمان دمو رزرو
                            کنید
                        </p>
                        <a href="/demo-request"
                           class="text-white border-slate-200 border-2 rounded-lg px-3 py-1 inline-block my-12 hover:text-zinc-900 hover:bg-slate-200">
                            درخواست دمو
                        </a>

                    </div>
                    <div class="lg:col-span-2 xl:col-span-1">
                        <div class="grid gap-12 md:grid-cols-2">
                            <x-book :catalogue="2"/>
                            <x-book :catalogue="1"/>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        {{--benefits--}}
        @if(isset($extra['benefits']['items']) && count($extra['benefits']['items']))
            <section class="inner-container my-24">
                <h2 class="text-center">
                    مزایای سیستم ساز
                </h2>
                <ul class="p gap-6 grid lg:grid-cols-2 2xl:grid-cols-3">
                    @foreach($meta['benefits']['items'] as $benefit)
                        @if(empty($benefit['title']))
                            @continue
                        @endif
                        <li data-aos="zoom-in" data-aos-delay="{{300 * $loop->index}}">
                            <x-benefit-item :benefit="$benefit"/>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        {{--FAQ--}}
        <x-faq.section :faq="$extra['faq'] ?? []"/>

    </main>


</x-client-layout>
