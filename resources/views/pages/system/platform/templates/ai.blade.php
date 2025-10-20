<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.platformPages.edit',$page)}}</x-slot>

    <!-- header -->
    <x-banner.small :title="$page->title" :breadcrumb="$page->breadcrumb()" description="{{$page->motto}}"/>

    {{--Intro--}}
    <main id="page-content">
        <div class="inner-container">
            @if($page->introduction)
                <div class="mb-12 lg:grid-cols-2 grid gap-6 items-center">
                   <div>
                       {!! $page->introduction !!}
                   </div>
                    <div>
                        <img alt="{{$page->title}}" src="{{$page->featured_image}}"  width="600" height="400" fetchpriority="low" decoding="async" loading="lazy">
                    </div>
                </div>
            @endif
            @if($page->body)
                <div class="mb-12">
                    {!! $page->body !!}
                </div>
            @endif
        </div>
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


        @isset($extra['features']['items'] )
            <section class="inner-container  my-24">
                @if(isset($extra['features']['title']))
                    <h3 class="text-center">
                        {{$extra['features']['title']}}
                    </h3>
                @endif
                @if(isset($extra['features']['description']))
                    {!! $extra['features']['description']!!}
                @endif
                <div class="grid gap-6 lg:grid-cols-2">
                    <div x-data="{open:false}">
                        <ul class="space-y-3" id="advantages-list" role="list" data-aos="zoom-in">
                            @foreach($extra['features']['items']  as $feature)
                                @if($feature['title'])
                                    <li x-data="{item:{{$loop->index}}}"
                                        class="{{$loop->index > 5 ? 'hidden' : ''}} advantages-item transition-all duration-300 ease-linear"
                                        :class="{'hidden' : item > 5 && !open}"
                                        role="listitem">

                                        {{$feature['title']}}
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                        @if(count($extra['features']['items']) > 6)
                            <div class="mt-12">
                                <button type="button" role="button" id="reveal-advantages-list"
                                        aria-controls="advantages-list"
                                        :class="open ? 'hidden' : ''" @click="open=!open"
                                        class="text-secondary-600">
                                    {{__('more items')}}
                                </button>
                            </div>
                        @endif
                    </div>
                    <div class="sticky top-2 h-full">
                        @isset($extra['features']['image'] )
                            <img src="{{$extra['features']['image']}}"
                                 alt="{{$extra['features']['title'] ?? 'ویزگی های هوش مصنویع برسا'}}" class="mx-auto"
                                 width="400" height="300" fetchpriority="low" decoding="async" loading="lazy">
                        @endisset

                    </div>
                </div>
            </section>

        @endisset
        {{-- Projects --}}
        @if($extra['projects'])
            <section class="mb-24 inner-container">
                @isset( $extra['projects']['title'])
                    <h2 class="text-center">
                        {{$extra['projects']['title']}}
                    </h2>
                @endisset
                @isset( $extra['projects']['description'])
                    {!! $extra['projects']['description']!!}
                @endisset

                <div x-data=" { tabSelected: 1, tabId: $id('tabs'),
                      tabButtonClicked(tabButton){
                      this.tabSelected = tabButton.id.replace(this.tabId + '-', '');
                      this.tabRepositionMarker(tabButton);
                       const tabButtons = document.querySelectorAll('.tab-button');
                       },
                       tabRepositionMarker(tabButton){
                      this.$refs.tabMarker.style.width=tabButton.offsetWidth + 'px';
                      this.$refs.tabMarker.style.left=tabButton.offsetLeft + 'px';
                      this.$refs.tabMarker.style.top=tabButton.offsetTop + 'px';
                      },
                      tabContentActive(tabContent){
                          return this.tabSelected == tabContent.id.replace(this.tabId + '-content-', '');
                      }
                 }"
                     x-init="tabRepositionMarker($refs.tabButtons.firstElementChild);"
                     class="relative w-full mt-24 mb-6 border border-slate-200">

                    <div x-ref="tabButtons"
                         class=" bg-white w-11/12  mx-auto relative flex  items-center justify-center text-black select-none -mt-12">
                        @foreach($extra['projects']['items'] ?? [] as $project)
                            <button :id="$id(tabId)" @click="tabButtonClicked($el);" type="button"
                                    class="shadow-inner border border-slate-200 relative z-20 inline-flex flex-col items-center justify-center w-full text-sm font-medium transition-all p-6 cursor-pointer  tab-button rounded-lg">
                                {{$project['title']}}
                            </button>
                        @endforeach
                        <div x-ref="tabMarker" x-cloak
                             class="absolute left-0 z-10 w-1/2 h-full duration-300 ease-out tab-button-indicator shadow">
                            <div
                                class="w-full h-full bg-gradient-to-tr to-secondary-300 from-secondary-500 rounded-md shadow-sm"></div>
                        </div>
                    </div>
                    <div class="relative w-full content p-3">
                        @foreach($extra['projects']['items'] ?? [] as $project)
                            <div :id="$id(tabId + '-content')" x-show="tabContentActive($el)" class="relative">
                                <div class="grid gap-6 md:grid-cols-2 items-center">
                                    <div class="">
                                        {!! $project['description'] !!}
                                    </div>
                                    <div>
                                        @if($project['url']['address'])
                                            <div class="p-3 rounded-lg bg-primary-900">
                                                <video poster="{{$project['image'] ?? ''}}" controls muted
                                                       width="800"
                                                       height="450"
                                                       src="{{$project['url']['address']}}"></video>

                                            </div>
                                        @elseif($project['image'])
                                            <img src="{{$project['image']}}" alt="{{$project['title'] ?? 'پروژه هوش مصنوعی برسا نوین رای'}}" loading="lazy" fetchpriority="low" decoding="async" width="800" height="400">
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
            </section>
        @endif
        {{--FAQ--}}
        <div class="bg-slate-50 py-24">
            <x-software.demo/>
        </div>
        @if(isset($extra['faq']) && count($extra['faq']))
            <x-faq.section :faq="$extra['faq']"/>
        @endif
    </main>
</x-client-layout>
