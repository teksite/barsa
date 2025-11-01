<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.platform.pages.edit',$page)}}</x-slot>
    <main id="page-content">
        <!-- header -->
        <x-banner.small :title="$page->title" :breadcrumb="$page->breadcrumb()" description="{{$page->motto}}"/>

        {{--Intro--}}
        <div class="inner-container mt-24">
            <div class="mb-24">
                {!! $page->introduction !!}
                {!! $page->body !!}
                @isset($extra['visualization'])
                    <div class="mt-12 px-6 pt-6 pb-3 rounded-lg md:w-3/4 shadow-lg mx-auto bg-zinc-900">
                        <figure>
                            <video src="{{$extra['visualization']['video']}}" loop autoplay muted
                                   poster="{{$extra['visualization']['image'] ?? $page->featured_image}}"
                                   class="rounded mx-auto"></video>
                            <figcaption
                                class="text-center text-zinc-50 mt-3">{{$extra['visualization']['title'] ?? $page->title}}</figcaption>
                        </figure>
                    </div>

                @endif


            </div>
            @isset($extra['features'])
                <section class="mb-24">
                    @isset( $extra['features']['title'])
                        <h2 class="text-center">
                            {{$extra['features']['title']}}
                        </h2>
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
                             class="bg-zinc-50  w-11/12 md:w-2/3 mx-auto relative flex  items-center justify-center  select-none -mt-12">
                            @foreach($extra['features']['items'] ?? [] as $feature)
                                <button :id="$id(tabId)" @click="tabButtonClicked($el);" type="button"
                                        class=" shadow-inner bordering relative z-20 inline-flex flex-col items-center justify-center w-full text-sm font-medium transition-all p-6 cursor-pointer  tab-button rounded-lg">
                                    {{$feature['title']}}
                                </button>
                            @endforeach
                            <div x-ref="tabMarker" x-cloak
                                 class="absolute left-0 z-10  w-1/2 h-full duration-300 ease-out tab-button-indicator shadow">
                                <div
                                    class="w-full h-full bg-gradient-to-tr to-second_color_alt from-second_color_darker rounded-md shadow-sm"></div>
                            </div>
                        </div>
                        <div class="relative w-full content p-3">
                            @foreach($extra['features']['items'] ?? [] as $feature)
                                <div :id="$id(tabId + '-content')" x-show="tabContentActive($el)" class="relative">
                                    <div class="grid gap-6 lg:grid-cols-3 items-center">
                                        <div class="lg:col-span-2 py-6">
                                            {!! $feature['content'] ?? '' !!}
                                        </div>
                                        <div>
                                            @isset($feature['image'])
                                                <img src="{{$feature['image']}}"
                                                     alt="{{$feature['title'] ?? $page->title}}" width="400"
                                                     height="400" fetchpriority="low" decoding="async"
                                                     class="aspect-square rounded-2xl">
                                            @endisset
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                        </div>
                    </div>
                </section>
            @endisset
            @isset($extra['reports'])
                <section>
                    @isset($extra['reports']['title'])
                        <h2>
                            {{$extra['reports']['title']}}
                        </h2>
                        {!! $extra['reports']['content'] ?? '' !!}
                    @endisset
                    @php
                        $reposts=collect($extra['reports']['items'] ?? [])->map(function($report){
                           return [
                               'photo'=>$report['image'],
                               'thumb'=>$report['icon'],
                               'alt'=>$report['title'],
                               ];
                        })->values()->toArray();
                    @endphp
                    <div x-data="{ imageGalleryOpened: false, imageGalleryActiveUrl: null, imageGalleryImageIndex: null,imageGallery:{{json_encode($reposts)}},
                    imageGalleryOpen(event) {
                    this.imageGalleryImageIndex = event.target.dataset.index;
                    this.imageGalleryActiveUrl = event.target.getAttribute('data-src');
                    this.imageGalleryOpened = true;
                },
                imageGalleryClose() {
                    this.imageGalleryOpened = false;
                    setTimeout(() => this.imageGalleryActiveUrl = null, 300);
                },
                imageGalleryNext(){
                    this.imageGalleryImageIndex = (this.imageGalleryImageIndex == this.imageGallery.length) ? 1 : (parseInt(this.imageGalleryImageIndex) + 1);
                    this.imageGalleryActiveUrl = this.$refs.gallery.querySelector('[data-index=\'' + this.imageGalleryImageIndex + '\']').getAttribute('data-src');
                },
                imageGalleryPrev() {
                    this.imageGalleryImageIndex = (this.imageGalleryImageIndex == 1) ? this.imageGallery.length : (parseInt(this.imageGalleryImageIndex) - 1);
                    this.imageGalleryActiveUrl = this.$refs.gallery.querySelector('[data-index=\'' + this.imageGalleryImageIndex + '\']').getAttribute('data-src');

                }
        }"
                         @image-gallery-next.window="imageGalleryNext()" @image-gallery-prev.window="imageGalleryPrev()"
                         @keyup.right.window="imageGalleryNext();" @keyup.left.window="imageGalleryPrev();"
                         class="w-full h-full select-none">
                        <div
                            class="max-w-6xl mx-auto duration-1000 delay-300 opacity-0 select-none ease animate-fade-in-view"
                            style="translate: none; rotate: none; scale: none; opacity: 1; transform: translate(0px, 0px);">
                            <ul x-ref="gallery" id="gallery" class="grid grid-cols-2 gap-6 lg:grid-cols-4">
                                <template x-for="(image, index) in imageGallery">
                                    <li>
                                        <x-box class="!p-0">
                                            <figure>
                                                <img x-on:click="imageGalleryOpen" :src="image.thumb"
                                                     :data-src="image.photo" :alt="image.alt" :data-index="index+1"
                                                     class="object-cover select-none w-full h-auto bg-gray-200 rounded cursor-zoom-in"
                                                     loading="lazy" fetchpriority="low" decoding="async">
                                                <figcaption class="flex items-center justify-center px-3 py-1">
                                                    <span x-text="image.alt" class="text-sm p">x-text="image.alt"</span>
                                                </figcaption>
                                            </figure>
                                        </x-box>
                                    </li>
                                </template>
                            </ul>
                        </div>
                        <template x-teleport="body">
                            <div
                                x-show="imageGalleryOpened"
                                x-transition:enter="transition ease-in-out duration-300"
                                x-transition:enter-start="opacity-0"
                                x-transition:leave="transition ease-in-in duration-300"
                                x-transition:leave-end="opacity-0"
                                @click="imageGalleryClose"
                                @keydown.window.escape="imageGalleryClose"
                                x-trap.inert.noscroll="imageGalleryOpened"
                                x-cloak
                                class="bg-zinc-600/50 backdrop-blur fixed inset-0 z-[99] flex items-center justify-center  bg-opacity-50 select-none cursor-zoom-out">
                                <div class="relative flex items-center justify-center w-11/12 xl:w-4/5 h-11/12">
                                    <div @click="$event.stopPropagation(); $dispatch('image-gallery-prev')"
                                         class="absolute left-0 flex items-center justify-center text-zinc-600 translate-x-10 rounded-full cursor-pointer xl:-translate-x-24 2xl:-translate-x-32 bg-zinc-300/20 w-14 h-14 hover:bg-zinc-300/50">
                                        <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none"
                                             viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M15.75 19.5L8.25 12l7.5-7.5"/>
                                        </svg>
                                    </div>
                                    <img
                                        x-show="imageGalleryOpened"
                                        x-transition:enter="transition ease-in-out duration-300"
                                        x-transition:enter-start="opacity-0 transform scale-50"
                                        x-transition:leave="transition ease-in-in duration-300"
                                        x-transition:leave-end="opacity-0 transform scale-50"
                                        class="object-contain object-center w-full h-full select-none cursor-zoom-out"
                                        :src="imageGalleryActiveUrl" alt="" style="display: none;">
                                    <div @click="$event.stopPropagation(); $dispatch('image-gallery-next');"
                                         class="absolute right-0 flex items-center justify-center text-zinc-600 -translate-x-10 rounded-full cursor-pointer xl:translate-x-24 2xl:translate-x-32 bg-zinc-300/20 w-14 h-14 hover:bg-zinc-300/50">
                                        <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none"
                                             viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                </section>
            @endisset
        </div>

        <div class="bg-zinc-100 pb-24 pt-24 mt-24">
            <x-software.demo :pageTitle="$page->title"/>
        </div>
        {{--FAQ--}}
        <x-faq.section :faq="$page->faq"/>


    </main>


</x-client-layout>
