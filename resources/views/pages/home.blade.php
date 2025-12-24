<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.pages.edit',$page)}}</x-slot>

    <main id="main-page" class="main-page">
        @isset($extra['banner'])
            <header class=" mb-24">
                @if(count($extra['banner']['items'] ?? []) > 1)
                    <div dir="rtl" class="swiper" id="homepageSlider">
                        <div class="swiper-wrapper">
                            @foreach($extra['banner']['items'] ?? [] as $banner)
                                <div class="swiper-slide min-h-screen-1/2  w-screen-1/2 main-slider-{{$loop->iteration}}">
                                    <div class="w-full min-h-screen-1/2  w-screen-1/2 lg:h-[600px] bg-cover bg-center bg-no-repeat homepageSlider_background overflow-hidden relative">
                                        <img src="{{$banner['image']?? ''}}" alt="{{$banner['title']}}" loading="lazy" width="1900" height="600" class="w-full h-full absolute inset-0 -z-10" fetchpriority="high" decoding="sync">
                                        <div class="w-full h-full p-12 grid items-center gap-6 lg:grid-cols-2">
                                            <div class="homepageSlider_desc_box order-2 lg:order-1">
                                                @if($loop->index===0)
                                                    <h1 class="h1 font-bold mb-12 block homepageSlider_title">
                                                        {{$banner['title']}}
                                                    </h1>
                                                @else
                                                <h2 class="h1 font-bold mb-12 block homepageSlider_title">
                                                     {{$banner['title']}}
                                                </h2>
                                                @endif
                                                @if($banner['content'])
                                                    <p class="p text-lg block homepageSlider_description">
                                                 {!! $banner['content'] !!}
                                                    </p>
                                                @endif
                                                <div class="flex flex-col md:flex-row items-center gap-6 my-6">
                                                    @if(isset($banner['link_url'] , $banner['link_title']))
                                                        <x-link.outline :href="$banner['link_url']" color="primary" size="md">
                                                            {{$banner['link_title']}}
                                                        </x-link.outline>
                                                    @endif
                                                    @if(isset($banner['link_url_2'] , $banner['link_title_2']))
                                                        <x-link.outline :href="$banner['link_url_2']" color="secondary" size="md">
                                                            {{$banner['link_title_2']}}
                                                        </x-link.outline>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="homepageSlider_image_box self-center order-1 lg:order-2">
                                                @isset($banner['icon'])
                                                    <img src="{{$banner['icon']}}" alt="{{$banner['title'] ?? $page->title}}"
                                                         width="900"
                                                         height="500" fetchpriority="high" decoding="async" loading="lazy"
                                                         class="homepageSlider_image mx-auto">
                                                @endisset
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>

                @elseif(count($extra['banner']['items'] ?? []) === 1)
                    <div dir="rtl" class="homeBanner" id="homeBanner">
                        @foreach($extra['banner']['items'] ?? [] as $banner)
                            <div class="w-full  bg-cover bg-center bg-no-repeat homepageSlider_background overflow-hidden relative">
                                <img src="{{$banner['image']?? ''}}" alt="{{$banner['title']}}" loading="eager"
                                     width="1900" height="600"
                                     class="w-full h-full absolute inset-0 -z-10" fetchpriority="high" decoding="sync">
                                <div class="w-full h-full p-12 grid items-center gap-6 lg:grid-cols-2">
                                    <div class="homepageSlider_desc_box order-2 lg:order-1">
                                        <h1 class="h1 font-bold mb-12 block homepageSlider_title">
                                            {{$banner['title']}}
                                        </h1>
                                        @if($banner['content'])
                                            <p class="p text-lg block homepageSlider_description">
                                                {!! $banner['content'] !!}
                                            </p>
                                        @endif
                                        <div class="flex flex-col md:flex-row items-center gap-6 my-6">
                                            @if(isset($banner['link_url'] , $banner['link_title']))
                                                <x-link.outline :href="$banner['link_url']" color="primary" size="md">
                                                    {{$banner['link_title']}}
                                                </x-link.outline>
                                            @endif
                                            @if(isset($banner['link_url_2'] , $banner['link_title_2']))
                                                <x-link.outline :href="$banner['link_url_2']" color="secondary" size="md">
                                                    {{$banner['link_title_2']}}
                                                </x-link.outline>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="homepageSlider_image_box self-center order-1 lg:order-2">
                                        @isset($banner['icon'])
                                            <img src="{{$banner['icon']}}" alt="{{$banner['title'] ?? $page->title}}"
                                                 width="900"
                                                 height="500" fetchpriority="high" decoding="async" loading="lazy"
                                                 class="homepageSlider_image mx-auto">
                                        @endisset
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </header>
        @endisset
        @isset($extra['introduction'])
            <section class="">
                <div class="inner-container">
                    @isset($extra['introduction']['title'])
                        <h2 class="text-center">
                            {{$extra['introduction']['title']}}
                        </h2>
                    @endisset
                    {!! $extra['introduction']['content'] ??'' !!}
                </div>
                @if(isset($extra['introduction']['items']) && count($extra['introduction']['items']))
                    <div
                        class="relative lg:min-h-screen-3/4 lg:h-screen-3/4 inner-container-wide bg-theme-process bg-center bg-no-repeat mt-6">
                        @isset($extra['introduction']['image'])
                            <img src="{{$extra['introduction']['image']}}"
                                 alt="{{$extra['introduction']['title'] ?? __(config('app.name'))}}" width="450"
                                 height="404" class="mx-auto xl:absolute bottom-0 start-1/2 xl:translate-x-1/2"
                                 loading="lazy" fetchpriority="high" decoding="async">
                        @endisset
                        @foreach($extra['introduction']['items'] as $item)
                            <div
                                class="x-box lg:absolute xl:max-w-96 bg-white/50 backdrop-blur p-3 rounded-lg bordering shadow-lg upDownTransition mb-6  {{$loop->index % 2 ===0 ? 'right-5' : 'left-5'}} {{$loop->index > 1 ? 'top-5' : 'bottom-5'}}">
                                @isset($item['title'])
                                    <div class="flex items-center justify-start gap-3">
                                        <span
                                            class="flex items-center justify-center p-2 bg-main_color_darker rounded-lg shadow shadow-main_color_darker">
                                            <i class="tkicon stroke-zinc-50 stroke-2" data-icon="tick-circle"
                                               size="20"></i>
                                        </span>
                                        <h3 class="!h5 !mb-0">
                                            {{$item['title']}}
                                        </h3>
                                    </div>
                                @endisset
                                @isset($item['content'])
                                    <hr class="border-zinc-300 my-2">
                                    {!! $item['content'] !!}
                                @endisset
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        @endisset
        @isset($extra['features'])
            <section class="py-24 bg-zinc-900 bg-no-repeat bg-cover bg-theme-1">
                @isset($extra['features']['title'])
                    <h2 class="text-zinc-50 text-center">
                        {{$extra['features']['title']}}
                    </h2>
                @endisset
                {!! $extra['features']['content'] !!}
                <div
                    class="inner-container grid lg:grid-cols-2 xl:grid-cols-4 xl:grid-rows-2 gap-6 items-stretch mt-12">
                    @foreach($extra['features']['items'] ?? [] as $feature)
                        <div @class([
                     'h-full'=>$loop->iteration==1,
                     'h-full xl:col-span-2'=>$loop->iteration==2,
                     'h-full xl:col-span-2 xl:col-start-1 xl:row-start-2'=>$loop->iteration==3,
                     'h-full xl:col-start-3 xl:row-start-2'=>$loop->iteration==4,
                     'h-full xl:col-start-4 xl:row-start-1'=>$loop->iteration==5,
                     'h-full xl:col-start-4 xl:row-start-2'=>$loop->iteration==6,
                    ])>
                            <div class="bordering rounded-lg p-3 h-full bg-zinc-900">
                                @isset($feature['title'])
                                    <h3 class="!text-gray-200">
                                        {{$feature['title']}}
                                    </h3>
                                @endisset

                                @isset($feature['content'])
                                    <p class="text-sm !text-zinc-50 leading-7">
                                        {!!  $feature['content'] !!}
                                    </p>
                                @endisset

                                @isset($feature['link_title'],$feature['link_url'])
                                    <div class="mt-6">
                                        <a href="{{$feature['link_url']}}" title="{{$feature['link_title']}}"
                                           class="mx-auto w-full text-zinc-50 text-center group  transition-all duration-100 ease-in py-2 bg-gray-700 hover:bg-gray-800 rounded flex items-center justify-center gap-3">
                                            {{$feature['link_title']}}
                                            <i class="tkicon rotate-45 group-hover:rotate-0 stroke-2 transition-all duration-100 ease-in"
                                               data-icon="arrow-left" size="18"></i>
                                        </a>
                                    </div>
                                @endisset
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endisset
        @isset($extra['solutions'])
            <div class="relative bg-slate-200 py-24">
                <div class="inner-container">
                    @foreach($extra['solutions']['items'] ?? [] as $solution)
                        <div class="sticky top-0 min-h-screen-2/3 flex items-center">
                            <section class=" grid gap-12 xl:grid-cols-2 p-6 items-center bg-slate-200">
                                <div>
                                    <h3 class="lg:text-3xl mb-0">
                                        {{$solution['title']}}
                                    </h3>
                                    <hr class="border-zinc-300 my-2">
                                    {!! $solution['content'] ?? '' !!}
                                    @isset($solution['link_title'] , $solution['link_url'])
                                        <a class="text-main_color hover:text-main_color_alt font-bold text-sm"
                                           title="{{$solution['link_title']}}"
                                           href="{{$solution['link_url']}}">{{$solution['link_title']}}</a>
                                    @endisset
                                </div>
                                <div>
                                    <img src="{{$solution['image']}}" width="900" height="600"
                                         alt="{{$solution['title'] ?? __('solution')}} {{__(config('app.name'))}} "
                                         class="w-full mx-auto"
                                         loading="lazy" decoding="auto" fetchpriority="low">
                                </div>
                            </section>
                        </div>
                    @endforeach
                </div>
            </div>
        @endisset
        <section class="pt-24 pb-12 shadow-inner">
            @isset($extra['about'])
                <div class="inner-container grid gap-12 lg:grid-cols-2">
                    <div>
                        @isset($extra['about']['title'])
                            <h2>
                                {!! $extra['about']['title'] !!}
                            </h2>
                        @endisset
                        {!! $extra['about']['content'] ?? '' !!}
                    </div>
                    <div>
                        @isset($extra['about']['image'])
                            <img src="{{$extra['about']['image']}}"
                                 alt="{{__($extra['about']['title'] ?? __(config('app.name')))}}" width="682"
                                 height="512" loading="lazy" fetchpriority="low" decoding="async" type="image/svg+xml"
                                 class="w-1/2 sm:w-1/3 lg:w-2/3 h-auto mx-auto lg:me-0 lg:ms-auto">
                        @endisset

                    </div>

                </div>
            @endisset
            <div class="mt-12">
                <x-software.customers :customers="$extra['customers'] ?? []"/>
            </div>
        </section>

        {{--Posts--}}
        <section class="inner-container-wide mb-12">
            <div class="flex items-center gap-3 mb-6">
                <h2 class="min-w-fit !mb-0">
                    {{__('last posts')}}
                </h2>
                <hr class="w-full border-zinc-300">
                <a class="min-w-fit link-regular" href="{{route('blog.posts.index')}}"
                   title="{{__('visit :title',['title'=>__('posts')])}}">{{__('all')}}</a>
            </div>
            <ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-5" role="list">
                @foreach($posts as $post)
                    <li role="listitem">
                        <x-blog.single-box :post="$post"/>
                    </li>
                @endforeach
            </ul>
        </section>
    </main>
</x-client-layout>
