<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.platform.pages.edit',$page)}}</x-slot>

    <!-- header -->
    <x-banner.small :title="$page->title" :breadcrumb="$page->breadcrumb()" description="{{$page->motto}}"/>

    {{--Intro--}}
    <main id="page-content">
        <section class="inner-container mb-24">
            <div>
                {!! $page->introduction !!}
            </div>
        </section>

        @isset($extra['bpms'])
            <section class="inner-container mt-24">
                <div class="grid gap-12 lg:grid-cols-2 mb-24 items-center">
                    <div>
                        <h3>
                            {!! $extra['bpms']['title'] !!}
                        </h3>
                        {!! $extra['bpms']['body'] !!}
                    </div>
                    <div>
                        <img src="{{$extra['bpms']['image']}}" width="600" height="600" class="sticky top-1"
                             alt="{{$extra['bpms']['title']}}" decoding="async" fetchpriority="low" loading="lazy">
                    </div>
                </div>

            </section>
        @endisset

        @isset($extra['advantages'])
            <section class="pb-24 pt-12 mt-24 bg-gray-50">
                <i class="mx-auto tkicon fill-none stroke-primary-600 stroke-2" data-icon="shield-check" size="48"></i>
                @isset($extra['advantages']['title'])
                    <h2 class="text-center mt-6">
                        {{$extra['advantages']['title']}}
                    </h2>
                @endisset
                @isset($extra['advantages']['description'])
                    {!!  $extra['advantages']['description'] !!}
                @endisset
                <ul class="grid gap-6 lg:grid-cols-3 inner-container">
                    @foreach($extra['advantages']['items'] ?? [] as $advantage)
                        <li class="">
                            <x-box class="bg-white flex flex-col justify-between h-full">
                                <div>
                                    <h4 class="text-center">
                                        {{$advantage['title']}}
                                    </h4>
                                    {!! $advantage['description'] !!}
                                </div>
                                @if($advantage['image'])
                                    <img src="{{$advantage['image']}}" alt="{{$advantage['title']}}" width="500"
                                         height="120"
                                         class="mx-auto w-full border border-slate-200 rounded">
                                @endif

                            </x-box>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endisset
        <div class="bg-slate-50 py-24">
            <x-software.demo/>
        </div>

        <div class="inner-container my-24">
            <div class="grid lg:grid-cols-2 gap-6 items-center">
                <div class="text-center order-2 lg:order-1">
                    <x-box class="inline-flex mx-auto bg-slate-700 shadow-lg">
                        <video src="/uploads/videos/workflow-bpms.mp4" poster="/uploads/videos/workflow-bpms-cover.jpg"
                               autoplay loop muted  class=" border-2 border-slate-200 rounded "></video>
                    </x-box>
                </div>
                <div class="order-1 lg:order-2">
                    {!! $page->body !!}

                </div>
            </div>

        </div>


        {{--FAQ--}}
        @if(isset($extra['faq']) && count($extra['faq']))
            <x-faq.section :faq="$extra['faq']"/>
        @endif


    </main>
</x-client-layout>
