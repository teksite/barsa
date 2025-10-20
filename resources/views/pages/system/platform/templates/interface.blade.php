<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.platformPages.edit',$page)}}</x-slot>

    <!-- header -->
    <x-banner.small :title="$page->title" :breadcrumb="$page->breadcrumb()" description="{{$page->motto}}"/>

    {{--Intro--}}
    <main id="page-content">
        <div class="inner-container">
            @if($page->introduction)
                <div class="mb-24">
               {!! $page->introduction !!}
            </div>
            @endif
            @if($page->body)
              <div class="mb-24">
                  {!! $page->body !!}
              </div>
            @endif
        @foreach($extra['features']['items'] ?? [] as $features)
            <section class="grid lg:grid-cols-2 gap-12 mb-24 items-center">
                <div class="{{$loop->even ? 'lg:order-1' :''}}">
                    <h2 class="text-center lg:text-start">
                        {{$features['title']}}
                    </h2>
                    {!! $features['description'] !!}
                </div>
                <div>
                    @if($features['image'])
                        <img src="{{$features['image']}}" alt="{{$features['title']}}" decoding="async" loading="lazy" fetchpriority="low" width="600" height="400" >
                    @endif
                </div>
            </section>
        @endforeach


        </div>
        {{--FAQ--}}
        @if(isset($extra['faq']) && count($extra['faq']))
            <x-faq.section :faq="$extra['faq']"/>
        @endif


    </main>


</x-client-layout>
