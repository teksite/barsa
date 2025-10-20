<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.solutions.edit',$solution)}}</x-slot>

    <div id="page-content" class="solution-page">

        {{--Header--}}
        <header class="relative z-0 mx-auto">
            <div class="bg-no-repeat bg-center bg-cover bg-theme-5">
                <div class="mx-auto w-11/12">
                    <div class="flex flex-col items-center justify-center h-screen-1/2  min-h-screen-1/2 gap-6">
                        <h1 class="text-center text-3xl md:text-5xl xl:text-7xl text-bold text-blue-600">
                            {{$solution->title}}
                        </h1>
                        <p class="text-gray-600 text-center font-bold">
                            {{$solution->motto}}
                        </p>
                    </div>
                    <div class="text-center -mt-20 xl:-mt-16 2xl:-mt-20">
                        @if($solution->video)
                            <video src="{{$solution->video}}" preload="auto" poster="{{$solution->featured_image}}"
                                   controls
                                   class="mx-auto rounded-xl overflow-hidden border-2 border-slate-200 shadow-md shadow-slate-500">
                            </video>
                        @else
                            <img src="{{$solution->featured_image}}" alt="{{$solution->title}}" decoding="sync"
                                 loading="lazy" fetchPriority="high"
                                 class="mx-auto rounded-3xl overflow-hidden border-2 border-slate-200 shadow-md shadow-slate-500">
                        @endif
                    </div>
                    @if($solution->gallery->count())
                        @php($gallery=$solution->gallery->toArray())
                        <div class="gap-3 grid grid-cols-2 xl:block mt-6 xl:mt-0">
                            @isset($gallery[0])
                                <img src="{{$gallery[0]}}" alt="{{$solution->title}}" width="250" height="166"
                                     decoding="async" loading="lazy" fetchPriority="low"
                                     class="gallery_1 rounded-lg top-36 lg:start-3 2xl:start-24 border-2 border-slate-200 shadow-md shadow-slate-500 hidden xl:absolute 2xl:block mx-auto">
                            @endisset
                            @isset($gallery[1])

                                <img src="{{$gallery[1]}}" alt="{{$solution->title}}" width="250" height="166"
                                     decoding="async" loading="lazy" fetchPriority="low"
                                     class="gallery_2 rounded-lg top-36 lg:end-3 2xl:end-24 border-2 border-slate-200 shadow-md shadow-slate-500 hidden xl:absolute 2xl:block mx-auto">
                            @endisset

                        </div>
                        @isset($gallery[2])
                            <img src="{{$gallery[2]}}" alt="{{$solution->title}}" width="250" height="166"
                                 decoding="async" loading="lazy" fetchPriority="low"
                                 class="gallery_3 rounded-lg absolute bottom-36 xl:start-6 2xl:start-3/4 border-2 border-slate-200 shadow-md shadow-slate-500 hidden xl:block">
                        @endisset
                        @isset($gallery[3])
                            <img src="{{$gallery[3]}}" alt="{{$solution->title}}" width="250" height="166"
                                 decoding="async" loading="lazy" fetchPriority="low"
                                 class="gallery_4 rounded-lg absolute bottom-36 xl:end-6 2xl:end-3/4 border-2 border-slate-200 shadow-md shadow-slate-500 hidden xl:block">
                        @endisset
                    @endif
                </div>
            </div>
        </header>
        {{--Introduction--}}
        @if($solution->introduction)
            <section class="inner-container my-24">
                <div class="xl:w-3/4 mx-auto text-justify lg:text-last-center text-lg">
                    {!!  $solution->introduction !!}
                </div>
            </section>
        @endif
        {{--advantages--}}
        @if($solution->features && isset($solution->features->toArray()['items']) && count($solution->features->toArray()['items']))
            <section class="bg-gray-50">
                <div class="bg-no-repeat bg-cover md:bg-theme-4 py-24">
                    <div class=" w-11/12 max-w-screen-2xl mx-auto ">
                        <div class="mb-12 relative">
                            <h2 class="text-center">
                                {{__('advantages of')}}
                                <span class="text-secondary-600">
                                    {{$solution->title}}</span>
                                {{__(config('app.name'))}}
                            </h2>
                            <span class="text-2xl text-center text-gray-200 opacity-25 block mt-6">
                            {!! $solution->features['title'] !!}
                        </span>
                        </div>
                        <div x-data="{open:false}">
                            <ul class="grid gap-12 md:grid-cols-2 xl:grid-cols-3 items-stretch" id="advantages-list"
                                role="list">
                                @foreach($solution->features->toArray()['items'] as $feature)
                                    @if($feature['title'] && $feature['content'])
                                        <li x-data="{item:{{$loop->index}}}" data-aos="zoom-in"
                                            class="advantages-item transition-all duration-300 ease-linear"
                                            :class="{'hidden' : item > 5 && !open}"
                                            role="listitem">
                                            <div
                                                class="bg-white border border-slate-200 rounded-2xl p-6 h-full flex flex-col justify-between gap-3 shadow-lg ">
                                                <div>
                                                    <h3 class="">
                                                        {{$feature['title']}}
                                                    </h3>
                                                    <hr class="my-3">
                                                    <div class="">
                                                        {!! $feature['content'] !!}
                                                    </div>
                                                </div>
                                                @isset($feature['image'])
                                                    <img src="{{$feature['image']}}" width="500" height="120"
                                                         alt="{{$feature['title']}}"
                                                         class="w-full h-auto rounded-xl border border-slate-200">
                                                @endisset

                                            </div>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                            @if(isset($solution->features->toArray()['items']) && count($solution->features->toArray()['items']) > 6)
                                <div class="text-center mt-12">
                                    <button type="button" role="button" id="reveal-advantages-list"
                                            aria-controls="advantages-list" @click="open=!open"
                                            :class="open ? 'hidden' : ''"
                                            class="slate-gray-200 bg-blue-900 hover:bg-blue-700 px-6 pe-6 ps-6 py-1 rounded-lg transition-colors ease-linear shadow-lg font-semibold ring-2 ring-offset-2 ring-blue-900 ring-offset-gray-50">
                                        {{__('more items')}}
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </section>
        @endif

        {{--Catalogues--}}
        <section class="bg-zinc-900 mb-12">
            <div class="bg-no-repeat bg-cover bg-fixed bg-theme-4 py-24">
                <div class="grid gap-12 xl:grid-cols-2 items-center w-11/12 mx-auto">
                    <div>
                        <span class="text-slate-200  text-xl md:text-3xl font-bold mb-3 block p-light">
                            {{__('looking for more information on :title?',['title'=>$solution->title])}}
                        </span>
                        <p class="w-full text-slate-200 !mb-0">
                            {{__('to get more information, you can download the catalogs or book a demo time')}}

                        </p>
                        <a href="/demo-request"
                           class="text-gray-200 border-slate-200 border-2 rounded-lg px-3 py-1 inline-block my-12 hover:text-zinc-900 hover:bg-slate-200">
                            {{__('book a demo time')}}
                        </a>
                    </div>
                    <div class="lg:col-span-2 xl:col-span-1">
                        <div class="grid gap-12 {{$solution->catalog_id ? 'md:grid-cols-2' : 'md:grid-cols-1'}}">
                            @if($solution->catalog_id)
                                <x-book :catalogue="$solution->catalog_id"/>
                            @endif
                            <x-book :catalogue="1"/>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{--Body and Software--}}
        <section class="my-24">
            @if($solution->body)
                <div class="p mb-12 inner-container">
                    {!! $solution->body !!}
                </div>
            @endif

            @if(count($softwareGroup))
                <div x-data="{ activeAccordion: 'accordion-1', setActiveAccordion(id) { this.activeAccordion = (this.activeAccordion == id) ? '' : id } }"
                     class="space-y-6 inner-container relative w-full mx-auto bg-white border border-slate-200 divide-y divide-gray-200 rounded-lg">
                    @foreach($softwareGroup as $group=>$softwareList)
                        <div x-data="{ id: $id('accordion') }" class="cursor-pointer group shadow-lg " role="tablist">
                            <button id="group-{{$loop->iteration}}" :aria-expanded="activeAccordion==id" aria-controls="content-{{$loop->index}}" aria-label="نمایش  {{__($group)}}" type="button" role="tab" @click="setActiveAccordion(id)" class="flex items-center justify-between w-full p-4 select-none group-hover:underline hover:bg-gray-50" :class="activeAccordion==id? 'bg-gray-100' : ''">
                                <span>
                                    {{__($group)}}
                                </span>
                                <svg class="w-3 h-3 duration-200 ease-out" :class="{ 'rotate-180': activeAccordion==id }" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                            </button>
                            <div x-show="activeAccordion==id" x-collapse x-cloak  aria-labelledby="group-{{$loop->iteration}}"  id="content-{{$loop->index}}">
                                <div class="p-3">
                                    @isset($softwareList['description'])
                                            {!! $softwareList['description'] !!}
                                    @endisset
                                    <ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 items-center mt-12">
                                        @foreach($softwareList['software'] as $software)
                                            @php($parent=$loop->parent->index)
                                            <li class="">
                                                <div class="p-3 rounded-xl text-center bg-gradient-to-tr to-gray-900 {{$parent==0 ? 'from-blue-950 ':''}} {{$parent==1 ? 'from-red-950 ':''}} {{$parent==2 ? 'from-green-950 ':''}} {{$parent==3 ? 'from-yellow-950 ':''}} {{$parent==4 ? 'from-blue-950 ':''}} {{$parent==5 ? 'from-red-950 ':''}} {{$parent==6 ? 'from-green-950 ':''}}">
                                                    <div class="border border-primary-600 rounded-lg p-3 bg-theme-1">
                                                        <figure class="text-center p-3">
                                                            <img src="{{$software->icon}}" width="80" height="80"
                                                                 loading="lazy"
                                                                 fetchpriority="low" decoding="async"
                                                                 alt="{{$software->title}}" class="mx-auto mb-3">
                                                            <figcaption class="text-lg font-bold text-gray-200">
                                                                <a href="{{$software->path()}}"
                                                                   title="{{__('visit :title' ,['title'=>$software->title])}}">
                                                                    {{$software->title}}
                                                                </a>
                                                            </figcaption>
                                                        </figure>
                                                        <span class="block text-center text-gray-200 text-sm">
                                                                @if($software->excerpt)
                                                                <p>
                                                                        {{$software->excerpt}}
                                                                    </p>
                                                            @endif
                                                            </span>
                                                        <a href="{{$software->path()}}"
                                                           class="inline-block mt-6 bg-yellow-400 hover:bg-yellow-600 px-3 py-1 rounded-lg text-primary-950"
                                                           title="{{__('visit :title' ,['title'=>$software->title])}}">
                                                            {{__('visit')}}
                                                        </a>
                                                    </div>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>

                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        {{--benefits--}}
        @if($solution->benefits && isset($solution->benefits->toArray()['items']) && count($solution->benefits->toArray()['items']))
            @php($benefits = $solution->benefits->toArray())
            <section class="inner-container my-24">
                <h3 class="">
                    {{__('benefits of :title',['title'=>$solution->title]) }}
                </h3>
                <ul class="p gap-6 grid lg:grid-cols-2">
                    @foreach($benefits['items'] as $benefit)
                        @if(empty($benefit['title']))
                            @continue
                        @endif
                        <li>
                            <x-benefit-item :benefit="$benefit"/>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        {{--article and posts --}}
        @if($solution->article_id || $solution->category_id)
            <section class="inner-container mb-12 py-12">
                {{--Article--}}
                @if($solution->article_id)
                    <x-reveal :instance="$solution"/>
                @endif
                {{--relative posts (category) --}}
                @if($solution->category_id && $solution->postCategory->posts->count())
                    <div class="">
                        <div class="mb-12 flex items-center">
                            <h2 class="min-w-fit !mb-0">
                                {{__('relative posts')}}
                            </h2>
                            <hr class="w-full">
                            <a href="{{route('posts.index')}}?categories=مقالات دولت الکترونیک#posts"
                               class="text-blue-600 text-sm min-w-fit">
                                {{__('all relative :title',['title'=>__('posts')])}}
                            </a>
                        </div>
                        <ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-4" role="list">
                            @foreach($solution->postCategory->posts->take(4) as $post)
                                <li role="listitem">
                                    <article
                                        class="group bg-gray-50 rounded-lg overflow-hidden h-full flex flex-col justify-between border border-slate-200 shadow relative"
                                        role="article">
                                        <header class="mb-1">
                                            <img src="{{$post->featured_image}}" alt="{{$post->title}}"
                                                 class="aspect-3/2"
                                                 loading="lazy" fetchpriority="low" decoding="async">
                                            <h3 class="text-base !my-3 text-center px-3">
                                                <a href="{{$post->path()}}">
                                                    {{$post->title}}
                                                </a>
                                            </h3>
                                        </header>
                                        <footer class="flex items-center justify-end p-3">
                                            <a href="{{$post->path()}}" class="regular text-xs ">
                                                {{__('read')}}
                                            </a>
                                        </footer>
                                        <span
                                            class="bottom-0 start-0 w-3/4 h-16 rounded-full group-hover:bg-primary-600 absolute duration-300 ease-linear bg-gray-200 translate-x-1/2 translate-y-1/2"></span>
                                        <span
                                            class="w-full h-1 bottom-0 inset-x-0 absolute group-hover:bg-primary-600 transition-all duration-300 ease-linear bg-gray-200"></span>
                                    </article>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </section>
        @endif

        {{--FAQ--}}
        <x-faq.section :faq="$solution->faq"/>
    </div>
</x-client-layout>
