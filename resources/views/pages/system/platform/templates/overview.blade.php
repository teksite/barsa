<x-client-layout :seo="$seo">
    @push('headerScripts')
        <meta name="yn-tag" id="89a0231b-0da0-41ba-b07f-d3b1fb4ee328">
    @endpush
    <x-slot name="editAddressPage">{{route('admin.platform.pages.edit',$page)}}</x-slot>

    <!-- header -->
    <header
        class="min-h-screen-1/2 h-screen-3/4 flex items-center justify-center bg-main_color_darker bg-center bg-cover"
        style="background-image: url('{{$page->banner}}');">
        <div class="bg-no-repeat bg-center bg-cover py-24 w-full">
            <div class="inner-container grid gap-12 md:grid-cols-2 items-center">
                <div>
                    <h1 class="!text-white">
                        {{$page->title}}
                    </h1>
                    <p class="!text-gray-200">
                        {{$page->motto}}"
                    </p>
                    <div class="flex items-center justify-start gap-6">
                        <x-link.solid :text="__('request demo')" href="/demo-request" color="green" size="md">
                            {{__('request demo')}}
                        </x-link.solid>
                        <x-link.outline text="{{__('free version')}}" href="/barsa-system-builder/trial-download"
                                        color="white" size="md">
                            {{__('download :title' ,['title'=>__('free version')])}}
                        </x-link.outline>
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
            <hr class="my-12 border-slate-300">
            <div class="block my-24 ">
                {!! $page->body !!}
            </div>
        </div>

        {{--Explanation--}}
        @isset($extra['details'])
            <section class="inner-container my-12">
                @isset($extra['details']['title'])
                    <h2 class="text-center">
                        {{$extra['details']['title']}}
                    </h2>
                @endisset
                {!! $extra['details']['content'] !!}
                @if(isset($extra['details']['items']) && $extra['details']['items'])
                    <div class="mt-6">
                        @foreach($extra['details']['items'] as $item)
                            <section class="grid gap-6 lg:grid-cols-2 mb-24 items-center">
                                <div class="{{$loop->index % 2 === 0 ? '' : 'order-1 lg:order-2'}}">
                                    @isset($item['title'])
                                        <h3>
                                            {{$item['title']}}
                                        </h3>
                                        {!! $item['content'] ?? '' !!}
                                    @endisset
                                    @isset($item['link_url'])
                                        <div class="mt-3 flex justify-end">
                                            <a href="{{$item['link_url']}}" class="link-secondary">
                                                {{$item['link_title'] ?? __('visit')}}
                                            </a>
                                        </div>
                                    @endisset
                                </div>
                                <div class="{{$loop->index % 2 === 0 ? '' : 'order-1 lg:order-1'}}">
                                    <div>
                                        @isset($item['image'])
                                            <img src="{{$item['image']}}" width="400" height="266"
                                                 alt="{{$item['title'] ?? $page->title}}" class="mx-auto"
                                                 loading="lazy" fetchpriority="low" decoding="async">
                                        @endisset
                                    </div>
                                </div>
                            </section>
                        @endforeach
                    </div>
                @endif
            </section>
        @endisset
        {{--Qaute--}}
        @isset($extra['quotes'])
            <section class="inner-container mb-12 mt-12">
                <h2 class="text-center">
                    @isset($extra['quotes']['title'])
                        {{$extra['quotes']['title']}}
                    @endisset
                    @isset($extra['quotes']['content'])
                        <div class="text-center">
                            {!! $extra['quotes']['content'] !!}
                        </div>
                    @endisset
                </h2>
                <div class="lg:w-3/4 mx-auto mt-12 mb-12 flex flex-col lg:flex-row gap-12 items-start justify-center">
                    @foreach($extra['quotes']['items'] as $quote)
                        <x-reference-box logo="{{$quote['image']}}" class="w-full" linkText="{{$quote['link_title']}}"
                                         :link="$quote['link_url'] ?? ''">
                            {!! $quote['content'] ?? '' !!}
                        </x-reference-box>
                    @endforeach
                </div>
            </section>
        @endisset

        {{--STRUCTURE--}}
        <section class="inner-container mb-24">
            @isset($extra['parts'])
                @isset($extra['parts']['title'])
                    <h2 class="text-center">
                        {{$extra['parts']['title']}}
                    </h2>
                @endisset
                {!! $extra['parts']['content'] ?? '' !!}
                <div class="my-12">
                    <ul class="grid md:grid-cols-2 xl:grid-cols-3 gap-6 p">
                        @foreach($extra['parts']['items'] as $part)
                            <li>
                                <section class="x-box h-full flex flex-col justify-between px-6">
                                    <div>
                                        @isset($part['title'])
                                            <h3 class="text-center">
                                                {{$part['title']}}
                                            </h3>
                                        @endisset
                                        <div class="text-sm">
                                            {!! $part['content'] ?? '' !!}
                                        </div>
                                    </div>
                                    @isset($part['link_url'])
                                        <div class="text-center mt-3 justify-self-end w-full">
                                            <a class="!text-secondary-600 md:inline-block mx-auto px-3 py-2 text-center w-full bordering hover:bg-gray-100 rounded-lg"
                                               href="{{$part['link_url']}}">
                                                {{$part['link_title']  ?? __('visit')}}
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
                    {!! $extra['structure']['content']  ?? '' !!}
                    @isset($extra['structure']['image'])
                        <img src="{{$extra['structure']['image']}}"
                             alt="{{$extra['structure']['title'] ?? __('structure of :title' ,['title'=>__('systemsaz')])}}"
                             width="900" height="488" loading="lazy" decoding="async" fetchpriority="low"
                             class="mx-auto mix-blend-multiply">
                    @endisset
                    <ul class="space-y-6 p mt-6">
                        @foreach($extra['structure']['items'] as $structure)

                            <li class="flex flex-col md:flex-row items-center md:gap-6">
                                <div class="px-3 py-1 rounded min-w-fit w-1/4" @style([
                                    "background-color: #fab244" =>$loop->iteration == 1 ,
                                    "background-color: #f2704c" =>$loop->iteration == 2 ,
                                    "background-color: #73ab62" =>$loop->iteration == 3 ,
                                    ])>
                                    {{$structure['title'] ?? ''}}
                                </div>
                                <div class="bordering px-3 py-3 rounded w-full">
                                    {!! $structure['content'] ?? '' !!}
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endisset
        </section>

        <div class="bg-zinc-100 pb-24 pt-24 mt-24">
            <x-software.demo :pageTitle="$page->title"/>
        </div>

        <x-catalog.section :catalog="$extra['catalog'] ?? null" :title="__('systemsaz')"/>

        {{--benefits--}}
        @isset($extra['benefits'])
            <section class="inner-container my-24">
                @isset($extra['benefits']['title'])
                    <h2 class="text-center">
                        {{$extra['benefits']['title']}}
                    </h2>
                @endisset
                {!! $extra['benefits']['content']!!}
                @if(isset($extra['benefits']['items']) && count($extra['benefits']['items']))
                    <ul class="p gap-6 grid lg:grid-cols-2 2xl:grid-cols-3">
                        @foreach($extra['benefits']['items'] as $benefit)
                            <li>
                                <x-benefit-item :benefit="$benefit"/>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        @endisset

        {{--FAQ--}}
        <x-faq.section :faq="$page->faq ?? []"/>

    </main>


</x-client-layout>
