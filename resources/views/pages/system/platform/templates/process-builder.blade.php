<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.platform.pages.edit',$page)}}</x-slot>

    <!-- header -->
    <x-banner.small :title="$page->title" :breadcrumb="$page->breadcrumb()" description="{{$page->motto}}"/>

    <main id="page-content">
        <section class="inner-container mb-24 mt-24">
            <div>
                {!! $page->introduction !!}

            </div>
            <div class="grid gap-6 lg:grid-cols-2 my-12 items-center">
                <div>
                    {!! $page->body !!}
                </div>
                <div>
                    @isset($extra['single-media']['image'])
                        <img src="{{$extra['single-media']['image']}}" width="600" height="600" class="sticky top-1" alt="{{$extra['single-media']['title']?? $page->title}}" decoding="async" fetchpriority="low" loading="lazy">
                    @endisset
                </div>
            </div>
        </section>
        @isset($extra['advantages'])
            <section class="pb-24 pt-12 mt-24 bg-zinc-100">
                <i class="mx-auto tkicon fill-none stroke-main_color stroke-2" data-icon="shield-check" size="48"></i>
                @isset($extra['advantages']['title'])
                    <h2 class="text-center mt-6">
                        {{$extra['advantages']['title']}}
                    </h2>
                @endisset
                {!!  $extra['advantages']['content'] ?? '' !!}
                <ul class="grid gap-6 lg:grid-cols-3 inner-container">
                    @foreach($extra['advantages']['items'] ?? [] as $advantage)
                        <li class="">
                            <x-box class="bg-white flex flex-col justify-between h-full p-6">
                                <div>
                                    <h4 class="text-center">
                                        {{$advantage['title']}}
                                    </h4>
                                    {!! $advantage['content']  ?? '' !!}
                                </div>
                                @if($advantage['image'])
                                    <img src="{{$advantage['image']}}" alt="{{$advantage['title']}}" width="500"
                                         height="120" fetchpriority="low" decoding="async" loading="lazy"
                                         class="mx-auto w-full border border-slate-200 rounded">
                                @endif

                            </x-box>
                        </li>
                    @endforeach
                </ul>
            </section>
            <div class="bg-zinc-100 py-24">
                <x-software.demo/>
            </div>
        @endisset
        @isset($extra['parts'])
            <div class="inner-container mt-24 mb-24">
                @isset($extra['parts']['title'])
                    <h2 class="text-center">
                        {{$extra['parts']['title']}}
                    </h2>
                @endisset
                {!! $extra['parts']['content'] ?? '' !!}
                @foreach($extra['parts']['items'] ?? [] as $part)
                    <section class="grid lg:grid-cols-2 gap-12 mb-24 items-center px-6">
                        <div class="{{$loop->even ? 'lg:order-1' :''}}">
                            @isset($part['title'])
                                <h2 class="text-start">
                                    {{$part['title']}}
                                </h2>
                            @endisset
                            {!! $part['content'] ?? '' !!}
                        </div>
                        <div>
                            @if(isset($part['video']))
                                <video src="{{$part['video']}}" poster="{{$part['image'] ?? $part->featured_image}}" autoplay="" loop="" muted="" class=" border-2 border-slate-200 rounded p-3 "></video>
                            @elseif(isset($part['image']))
                                <img src="{{$part['image']}}" alt="{{$part['title']}}" decoding="async"
                                     loading="lazy" fetchpriority="low" width="600" height="400"
                                     class="mix-blend-multiply">
                            @endif
                        </div>
                    </section>
                @endforeach
            </div>
        @endisset
        {{--FAQ--}}
        <x-faq.section :faq="$page->faq ?? []"/>


    </main>
</x-client-layout>
