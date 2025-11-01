<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.pages.edit',$page)}}</x-slot>
    <main id="page-content" class="consult-page">
        <x-banner.big :title="$page->title" :image="$page->banner" :breadcrumb="$page->breadcrumb()"/>
        <div class="inner-container ">
            <div class="my-24 gap-12 grid xl:grid-cols-2 ">
                <div class="">
                    {!! $page->body !!}

                </div>
                <section class="">
                    <x-box class="relative !p-6">
                        <h2 class="text-center mt-6">
                            {{__('consult form')}}
                        </h2>
                        <p class="text-sm text-center">
                            {{__('to book a free consultation and schedule a personalized session, contact us today')}}.
                        </p>
                        <x-questionnaire::form-layout form="12" :page="$page->title" />
                        <i class="tkicon !stroke-none !fill-zinc-300  absolute -z-10 -start-6 -top-8 hidden md:block"
                           data-icon="circle-texture" size="67"></i>
                        <i class="tkicon !stroke-none !fill-zinc-300  absolute -z-10 -end-6 -bottom-8 hidden md:block"
                           data-icon="circle-texture" size="67"></i>
                    </x-box>
                </section>
            </div>
            @isset($extra['explanation'])
                <div>
                    @isset($extra['explanation']['title'])
                        <h2>
                            {{$extra['explanation']['title']}}
                        </h2>
                    @endisset
                    {!! $extra['explanation']['content'] ?? '' !!}
                    @isset($extra['explanation']['image'])
                        <img src="{{$extra['explanation']['image']}}" alt="{{$page->title}}" width="900" height="600"
                             class="mx-auto my-6" loading="lazy" decoding="async" fetchpriority="low">
                    @endisset

                </div>

            @endisset
            @isset($extea['benefits'])
                <section class="my-24">
                    @isset($extea['benefits']['title'])
                        <h2 class="text-center text-primary-700">
                            {{$extea['benefits']['title']}}
                        </h2>
                    @endisset
                    {!! $extea['benefits']['content'] ?? '' !!}

                    @if(isset($extea['benefits']['items']) && count($extea['benefits']['items']))
                        <div class="grid lg:grid-cols-3 gap-6">
                            @foreach($extea['benefits']['items'] as $item)
                               @isset($item['image'])
                                    <figure class="text-center x-box">
                                        <img src="{{$item['image']}}" alt="{{$item['title'] ?? __('benefits')}}"
                                             width="100" height="100" class="mx-auto" fetchpriority="low" decoding="async" loading="lazy">
                                        @isset($item['title'])
                                            <figcaption>
                                                {{$item['title']}}
                                            </figcaption>
                                        @endisset
                                    </figure>
                                @endisset
                            @endforeach
                        </div>
                    @endif
                </section>
            @endisset
            @isset($extra['advantages'])
                @isset($extra['advantages']['title'])
                    <h2 class="text-center">
                        {{$extra['advantages']['title']}}
                    </h2>
                @endisset
                {!! $extra['advantages']['content'] ?? '' !!}
                @foreach($extra['advantages']['items'] ?? [] as $item)
                        <section class="grid gap-6 lg:grid-cols-2 my-12 items-center">
                            <div class="{{$loop->index % 2 === 0 ? 'order-2 lg:order-1' : 'order-1 lg:order-2'}}">
                                @isset($item['title'])
                                    <h3>{{$item['title']}}</h3>
                                @endisset
                                {!! $item['content'] !!}
                            </div>
                            <div class="{{$loop->index % 2 === 0 ? 'order-1 lg:order-2' : 'order-2 lg:order-1'}}">
                                @isset($item['image'])
                                    <img src="{{$item['image']}}" alt="{{$item['title']}}" width="400"
                                     height="400" class="mx-auto w-full h-auto" fetchpriority="low" decoding="async" loading="lazy">
                                @endisset
                            </div>
                        </section>
                @endforeach
            @endisset
        </div>
    </main>

</x-client-layout>
