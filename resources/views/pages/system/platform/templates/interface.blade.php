<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.platform.pages.edit',$page)}}</x-slot>
    <x-banner.small :title="$page->title" :breadcrumb="$page->breadcrumb()" description="{{$page->motto}}"/>

    {{--Intro--}}
    <main id="page-content">
        <div class="inner-container mt-24">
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
            <section class="grid lg:grid-cols-2 gap-12 mb-24 items-center px-6">
                <div class="{{$loop->even ? 'lg:order-1' :''}}">
                    <h2 class="text-center lg:text-start">
                        {{$features['title']}}
                    </h2>
                    {!! $features['content'] ?? '' !!}
                </div>
                <div>
                    @if($features['image'])
                        <img src="{{$features['image']}}" alt="{{$features['title']}}" decoding="async" loading="lazy" fetchpriority="low" width="600" height="400" class="mix-blend-multiply">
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
