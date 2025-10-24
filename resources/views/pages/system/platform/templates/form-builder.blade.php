<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.platform.pages.edit',$page)}}</x-slot>

    <!-- header -->
    <x-banner.small :title="$page->title" :breadcrumb="$page->breadcrumb()" description="{{$page->motto}}"/>
    {{--Intro--}}
    <main id="page-content">
        <section class="inner-container my-24">
            <div class="grid gap-12 lg:grid-cols-2 mb-12 items-center bordering rounded p-6">
                <div>
                    {!! $page->introduction !!}
                </div>
                <div>
                    @isset($extra['visualization']['video'])
                        <figure class="bg-zinc-100 p-1 rounded-lg  shadow-lg">
                            <video src="{{$extra['visualization']['video']}}" width="900" height="500" loop autoplay
                                   poster="{{$extra['visualization']['image'] ?? $page->featured_image}}"
                                   class="bordering border-2 rounded"></video>
                            <figcaption class="text-center mt-3">
                                {{$extra['visualization']['title'] ?? $page->title}}
                            </figcaption>
                        </figure>
                    @endisset
                </div>
            </div>
            <div class="mb-12">
                {!! $page->body !!}
            </div>

        </section>

        @isset($extra['facilities'])
            <section class="bg-zinc-100 pb-24 pt-24">
                <div class="inner-container">
                    @isset($extra['facilities']['title'])
                        <h2 class="text-center">
                            {{$extra['facilities']['title']}}
                        </h2>
                    @endisset
                    {!! $extra['facilities']['content'] ?? '' !!}
                    <div class="mb-12 grid lg:grid-cols-3 gap-6 mt-12">
                        @foreach($extra['facilities']['items'] as $facility)
                            <div class="bg-zinc-800 rounded-lg ">
                                <div class="bg-theme-1 p-6 flex flex-col justify-between h-full">
                                    @isset($facility['title'])
                                        <span class="text-xl text-zinc-50 block mb-6">
                                     {{$facility['title']}}
                                </span>
                                    @endisset
                                    {!! $facility['content'] ?? '' !!}
                                </div>
                            </div>
                        @endforeach


                    </div>
                </div>
            </section>
        @endisset
        @isset($extra['parts'])
            @isset($extra['parts']['title'])
                <h2 class="text-center">
                    {{$extra['parts']['title']}}
                </h2>
            @endisset
            {!! $extra['parts']['content'] ?? '' !!}
            <div class="inner-container my-24">
                @foreach($extra['parts']['items'] as $part)
                        <section class="grid gap-12 lg:grid-cols-2 mb-24">
                            <div class="{{$loop->iteration % 2 == 0 ? 'order-1 lg:order-2' :'order-2 lg:order-1'}}">
                                @isset($part['title'])
                                    <h3>
                                        {{$part['title']}}
                                    </h3>
                                @endisset
                                {!! $part['content'] !!}
                            </div>
                            <div class="{{$loop->iteration % 2 == 0 ? 'order-2 lg:order-1' :'order-1 lg:order-2'}}">
                                @isset($part['image'])
                                    <img src="{{$part['image']}}" width="600" height="400" class="sticky top-1" alt="{{$part['title'] ?? $page->title}}" decoding="async" fetchpriority="low" loading="lazy">
                                @endisset
                            </div>
                        </section>
                @endforeach
            </div>
        @endisset

        <div class="bg-zinc-100 py-24 mt-24">
            <x-software.demo/>
        </div>
        <x-faq.section :faq="$page->faq ?? []"/>


    </main>


</x-client-layout>
