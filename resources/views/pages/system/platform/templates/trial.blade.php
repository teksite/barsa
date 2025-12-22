<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.platform.pages.edit',$page)}}</x-slot>

    <main id="page-content">

        {{--Header--}}
        <header class="relative z-0  mx-auto">
            <div class="bg-no-repeat bg-center bg-cover bg-theme-5">
                <div class="mx-auto w-11/12">
                    <div class="flex flex-col items-center justify-center  min-h-screen-1/2 gap-6">
                        <h1 class="text-primary-950 text-center text-3xl md:text-5xl text-bold lg:w-1/2 lg:mx-auto">
                            {{$page->title}}
                        </h1>
                        <p class="text-main_color text-lg text-center font-bold">
                            {{__('the first platform for creating information and administrative systems based on')}}
                            <span class="text-second_color ">
                                LOW CODE BPMS
                            </span>
                        </p>
                        <div class="flex items-center justify-center gap-3">
                            <a href="/demo-request"
                               class="bg-main_color text-white px-6 py-2 rounded-full hover:bg-main_color_alt">
                                {{__('request demo')}}
                            </a>
                            <a href="/contact-us"
                               class="bg-zinc-300 text-zinc-600 px-6 py-2 rounded-full hover:bg-zinc-400">
                                {{__('contact us')}}
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </header>
        <section class="md:mt-24 mb-24">
            @if($page->introduction)
                <div class="text-center">
                    {!! $page->introduction !!}
                </div>
            @endif
            <div class="grid xl:grid-cols-2 gap-6 items-center inner-container">
                <div class="">
                    {!! $page->body !!}
                    @if(\Illuminate\Support\Facades\Route::has('downloads.get'))
                        <div class="mt-6">
                            <x-link.download-temp

                                :url="\Illuminate\Support\Facades\URL::temporarySignedRoute('downloads.get',now()->addDay(), ['file'=>'systemsaz-setup.zip'])"
                                :title="__('download :title' ,['title'=>__('free version')])"/>
                        </div>
                    @endif

                </div>
                <div class="">
                    @isset($extra['single-media']['image'])
                        <img src="{{$extra['single-media']['image']}}"
                             alt="{{$page->title}}" width="600" height="380"
                             class="w-full h-auto mx-auto" loading="lazy" fetchpriority="high" decoding="sync">
                    @endisset
                </div>
            </div>
        </section>
        @isset($extra['features'])
            <section class="inner-container mb-24">
                <div>
                    @isset($extra['features']['title'])
                        <h2 class="">
                            {{$extra['features']['title']}}
                        </h2>
                    @endisset
                    {!! $extra['features']['content'] ?? '' !!}
                </div>
                <table class="rounded-lg overflow-hidden my-12 mx-auto mb-12">
                    <thead>
                    <tr class="px-6 py-3">
                        @foreach($extra['features']['items']['titles'] as $title)
                            <th class="text-center bordering px-6 py-3  {{$loop->iteration === 2 ? 'text-zinc-50 bg-slate-600' :''}} {{$loop->iteration === 3  ? 'bg-second_color_alt text-zinc-50' :''}}">
                                {{$title}}
                            </th>
                        @endforeach
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($extra['features']['items']['options'] ?? [] as $tr)
                        <tr>
                            @foreach($tr as $td)
                                <td class="text-center bordering px-6 py-3 {{$loop->iteration === 1 ? 'text-start' : '' }}  {{$loop->iteration === 2 ? 'text-zinc-50 bg-slate-600' :''}} {{$loop->iteration === 3  ? 'bg-second_color_alt text-zinc-50' :''}}">
                                   <span class="">
                                        {{$td}}
                                   </span>
                                </td>
                            @endforeach
                        </tr>
                    @endforeach

                    </tbody>
                </table>
            </section>
        @endisset
        @isset($extra['requirements'])
            <section class="inner-container grid md:grid-cols-2 gap-6 items-center py-24">
                <div>
                    @isset($extra['requirements']['title'])
                        <h2>
                            {{$extra['requirements']['title']}}
                        </h2>
                    @endisset
                    <div class="mb-6">
                        {!! $extra['requirements']['content'] ?? '' !!}
                    </div>
                    @if(isset($extra['requirements']['items']) && count($extra['requirements']['items']))
                        <ol class="space-y-3 list-decimal list-inside">
                            @foreach($extra['requirements']['items'] as $item)
                                <li>
                                    {{$item}}
                                </li>
                            @endforeach
                        </ol>

                    @endif
                    @if(\Illuminate\Support\Facades\Route::has('downloads.get'))
                        <div class="mt-6">
                            <x-link.download-temp
                                :url="\Illuminate\Support\Facades\URL::temporarySignedRoute('downloads.get',now()->addDay(), ['file'=>'systemsaz-setup.zip'])"
                                :title="__('download :title' ,['title'=>__('free version')])"/>
                        </div>
                    @endif
                </div>
                <div>
                    @isset($extra['requirements']['image'])
                        <img src="{{$extra['requirements']['image']}}"
                             alt="{{$extra['requirements']['title'] ?? __('requirements of :title' ,['title'=>__('systemsaz')])}}"
                             decoding="async" loading="lazy" fetchpriority="low" class="mx-auto">
                    @endisset
                </div>
            </section>

        @endisset

        @isset($extra['training'])
            <section class="mb-24 inner-container">
                @isset($extra['training']['title'])
                    <h2>
                        {{$extra['training']['title']}}
                    </h2>
                @endisset
                {!! $extra['training']['content'] ?? '' !!}
                @if(isset($extra['training']['items']) && count($extra['training']['items']))
                    <ul class="grid gap-6 lg:grid-cols-3 p-3 mt-12">
                        @foreach($extra['training']['items'] as $item)
                            @if($item['video'])
                                <li>
                                    <x-box class="flex flex-col text-center !p-0">
                                        <video id="episode-video-{{$loop->iteration}}"
                                               class="video-js aspect-video block w-full h-auto" controls
                                               data-saver="false">
                                            <source src="{{$item['video']}}" type="application/x-mpegURL">
                                            <p class="vjs-no-js">
                                                {{__('active your JavaScript in your browser')}}
                                            </p>
                                        </video>
                                        <span class="w-full h5 my-3 mx-auto text-center block">
                                             {{$item['title'] ?? ''}}
                                        </span>
                                    </x-box>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                @endif
            </section>
        @endisset

        <div class="bg-zinc-100 py-24 mt-24">
            <x-software.demo :pageTitle="$page->title"/>
        </div>
        <x-faq.section :faq="$page->faq ?? []"/>

    </main>
</x-client-layout>
