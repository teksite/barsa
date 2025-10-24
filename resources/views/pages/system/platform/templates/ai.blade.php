<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.platform.pages.edit',$page)}}</x-slot>
    <x-banner.small :title="$page->title" :breadcrumb="$page->breadcrumb()" description="{{$page->motto}}"/>

    <main id="page-content">
        <div class="inner-container">
            @if($page->introduction)
                <div class="mb-12 mt-12 lg:grid-cols-2 grid gap-6 items-center">
                    <div>
                        {!! $page->introduction !!}
                    </div>
                    <div class="p-6 bordering rounded-xl">
                        <img alt="{{$page->title}}" src="{{$page->featured_image}}" width="600" height="400"
                             fetchpriority="low" decoding="async" loading="lazy">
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
                            <x-box class="flex flex-col justify-between h-full px-6">
                                <div>
                                    @isset($advantage['title'])
                                        <h4 class="text-center mb-6">
                                            {{$advantage['title']}}
                                        </h4>
                                    @endisset
                                    {!! $advantage['content'] ?? '' !!}
                                </div>
                                @if($advantage['image'])
                                    <img src="{{$advantage['image']}}" alt="{{$advantage['title'] ?? ''}}" width="500"
                                         height="120" fetchpriority="low" decoding="async" loading="lazy"
                                         class="mx-auto w-full bordering rounded">
                                @endif
                            </x-box>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endisset


        @isset($extra['features'])
            <section class="inner-container my-24">
                @if(isset($extra['features']['title']))
                    <h3 class="text-center">
                        {{$extra['features']['title']}}
                    </h3>
                @endif
                {!! $extra['features']['content'] ?? '' !!}
                <div class="grid gap-6 lg:grid-cols-2">
                    <div x-data="{open:false}">
                        @if(isset($extra['features']['items']) && count($extra['features']['items']))
                            <ul class="space-y-3 list-disc list-inside" id="advantages-list" role="list">
                                @foreach($extra['features']['items']  as $feature)
                                    <li x-data="{item:{{$loop->index}}}"
                                        class="{{$loop->index > 5 ? 'hidden' : ''}} advantages-item transition-all duration-300 ease-linear"
                                        :class="{'hidden' : item > 5 && !open}"
                                        role="listitem">
                                        {{$feature}}
                                    </li>
                                @endforeach
                            </ul>
                        @endif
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
                    <div class=" h-full">
                        <div class="sticky top-2 bordering rounded-xl p-6">
                            @isset($extra['features']['image'] )
                                <img src="{{$extra['features']['image']}}"
                                     alt="{{$extra['features']['title'] ?? __(':title properties', ['title'=>$page->title])}}"
                                     class="mx-auto" width="400" height="300" fetchpriority="low" decoding="async"
                                     loading="lazy">
                            @endisset

                        </div>
                    </div>
                </div>
            </section>
        @endisset
        {{-- Projects --}}
        @if($extra['projects'])
            <section class="mb-24 inner-container">
                @isset($extra['projects']['title'])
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
                     class="relative w-full mt-24 mb-6 bordering">

                    <div x-ref="tabButtons"
                           class="bg-zinc-50  w-11/12  mx-auto relative flex flex-col md:flex-row items-stretch justify-center select-none -mt-12 overflow-hidden">
                        @foreach($extra['projects']['items'] ?? [] as $project)
                            <button :id="$id(tabId)" @click="tabButtonClicked($el);" type="button"
                                    class="shadow-inner bordering relative z-20 inline-flex flex-col items-center justify-center w-full text-sm font-medium transition-all p-6 cursor-pointer  tab-button rounded-lg">
                                {{$project['title']}}
                            </button>
                        @endforeach
                        <div x-ref="tabMarker" x-cloak
                             class="absolute left-0 z-10 w-1/2 h-full duration-300 ease-out tab-button-indicator shadow">
                            <div
                                class="w-full h-full bg-gradient-to-tr to-second_color_alt from-second_color rounded-md shadow-sm"></div>
                        </div>
                    </div>
                    <div class="relative w-full content p-3">
                        @foreach($extra['projects']['items'] ?? [] as $project)
                            <div :id="$id(tabId + '-content')" x-show="tabContentActive($el)" class="relative">
                                <div class="grid gap-6 md:grid-cols-2 items-center">
                                    <div class="">
                                        {!! $project['content'] ?? '' !!}
                                    </div>
                                    <div>
                                        @if($project['video'])
                                            <div class="p-3 rounded-lg bg-color_primary_darker">
                                                <video poster="{{$project['image']  ??' '}}" controls muted
                                                       width="800"
                                                       height="450"
                                                       src="{{$project['video']}}"></video>

                                            </div>
                                        @elseif($project['image'])
                                            <img src="{{$project['image']}}"
                                                 alt="{{$project['title'] ?? __('project') . ' ' .$project['title']}}"
                                                 loading="lazy" fetchpriority="low" decoding="async" width="800"
                                                 height="400">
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
        <div class="bg-zinc-100 py-24 mt-24">
            <x-software.demo/>
        </div>

        <x-faq.section :faq="$page->faq ?? []"/>
    </main>
</x-client-layout>
