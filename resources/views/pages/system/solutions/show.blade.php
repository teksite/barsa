<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.system.solutions.edit',$solution)}}</x-slot>

    <main id="page-content" class="solution-page">

        {{--Header--}}
        <header class="relative z-0 mx-auto">
            <div class="bg-no-repeat bg-center bg-cover bg-theme-5">
                <div class="mx-auto w-11/12">
                    <div class="flex flex-col items-center justify-center h-screen-1/2  min-h-screen-1/2 gap-6">
                        <h1 class="text-center text-3xl md:text-5xl xl:text-7xl text-bold text-main_color">
                            {{$solution->title}}
                        </h1>
                        <p class="text-zinc-600 text-center font-bold">
                            {{$solution->motto}}
                        </p>
                    </div>
                    <div class="text-center -mt-20 xl:-mt-16 2xl:-mt-20">
                        @if($solution->video)
                            <video src="{{$solution->video}}" preload="auto" poster="{{$solution->featured_image}}"
                                   controls
                                   class="mx-auto rounded-xl overflow-hidden bordering border-2 shadow-md shadow-slate-600">
                            </video>
                        @else
                            <img src="{{$solution->featured_image}}" alt="{{$solution->title}}" decoding="sync"
                                 loading="eager" fetchPriority="high"
                                 class="mx-auto rounded-3xl overflow-hidden bordering border-2  shadow-md shadow-slate-600">
                        @endif
                    </div>
                    @if(count($solution->gallery))
                        <div class="gap-3 grid grid-cols-2 xl:block mt-6 xl:mt-0">
                            @foreach($solution->gallery as $item)
                                @if($item)
                                    <img src="{{$item}}" alt="{{$solution->title}}" width="250" height="166"
                                         decoding="async" loading="lazy" fetchPriority="low"
                                         class="gallery_{{$loop->iteration}} hidden rounded-lg bordering shadow-md shadow-slate-600  xl:absolute 2xl:block mx-auto
                                          @if($loop->index === 0)
                                          {{' top-36 lg:start-3 2xl:start-24 xl:absolute 2xl:block '}}
                                         @elseif($loop->index === 1)
                                         {{' top-36 lg:end-3 2xl:end-24 xl:absolute 2xl:block '}}
                                         @elseif($loop->index === 2)
                                         {{' absolute bottom-36 xl:start-6 2xl:start-3/4 xl:block '}}
                                         @elseif($loop->index === 3)
                                         {{' absolute bottom-36 xl:end-6 2xl:end-3/4 xl:block '}}
                                         @endif
                                         ">
                                @endif
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </header>
        {{--Introduction--}}
        @if($solution->introduction)
            <section class="inner-container my-24">
                <div class="xl:w-3/4 mx-auto  text-last-center">
                    {!!  $solution->introduction !!}
                </div>
            </section>
        @endif
        {{--advantages--}}
        @if($solution->features && isset($solution->features['items']) && count($solution->features['items']))
            <section class="bg-zinc-100">
                <div class="bg-no-repeat bg-cover md:bg-theme-4 py-24">
                    <div class="inner-container-wide">
                        <div class="mb-12 relative">
                            <h2 class="text-center relative z-10">
                                {{__('advantages of')}}
                                <span class="text-second_color">
                                    {{$solution->title}}</span>
                                {{__(config('app.name'))}}
                            </h2>
                            <span
                                class=" top-1/2 -translate-y-1/2 inset-x-0 z-0 select-none text-center text-2xl  text-zinc-300 absolute hidden md:block mt-6">
                            {!! $solution->features['title'] !!}
                        </span>
                        </div>
                        <div x-data="{open:false}">
                            <ul class="grid gap-12 md:grid-cols-2 xl:grid-cols-3 items-stretch" id="advantages-list"
                                role="list">
                                @foreach($solution->features['items'] as $feature)
                                    @if($feature['title'] && $feature['content'])
                                        <li x-data="{item:{{$loop->index}}}"
                                            class="advantages-item transition-all duration-300 ease-linear"
                                            :class="{'hidden' : item > 5 && !open}"
                                            role="listitem">
                                            <x-box class="p-6 h-full flex flex-col justify-between gap-3">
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
                                                         alt="{{$feature['title']}}" loading="lazy" decoding="async"
                                                         fetchpriority="low"
                                                         class="w-full h-auto rounded-xl bordering">
                                                @endisset
                                            </x-box>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                            @if(isset($solution->features['items']) && count($solution->features['items']) > 6)
                                <div class="text-center mt-12">
                                    <x-button.outline type="button" role="button" id="reveal-advantages-list"
                                                      aria-controls="advantages-list" @click="open=!open"
                                                      :class="open ? 'hidden' : ''"
                                                      size="md" color="white">
                                        {{__('more items')}}
                                    </x-button.outline>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </section>
        @endif
        {{--Catalogues--}}
        <x-catalog.section :catalog="$solution->catalog_id"/>

        <div class="bg-zinc-100 py-24">
            <x-software.customers/>
            <hr class="my-24 w-3/4 mx-auto border-zinc-600">
            <x-software.demo/>
        </div>
        {{--Body and Software--}}
        <section class="my-24">
            @if($solution->body)
                <div class="text mb-12 inner-container">
                    {!! $solution->body !!}
                </div>
            @endif

            @if(count($softwareGroup))
                @foreach($softwareGroup as $group=>$softwareList)
                    <div
                        class="inner-container p-6 softwareListBox rounded-lg bordering mb-12 shadow-lg x-box">
                        <ul class="space-y-6">
                            <li>
                                <div class="">
                                    <h3 class="-mt-9 ">
                                        <span class="inline-block bg-white bordering px-3 py-2 rounded-lg">
                                            {!! __($group) !!}
                                        </span>
                                    </h3>
                                    @isset($softwareList['description'])
                                        <p>
                                            {!! $softwareList['description'] !!}
                                        </p>
                                    @endisset
                                </div>
                                <ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-3 items-center mt-3">
                                    @foreach($softwareList['software'] as $software)
                                        @php($parent=$loop->parent->index)
                                        <li class="">
                                            <div
                                                class="p-3 rounded text-center bg-gradient-to-tr to-gray-900 {{$parent==0 ? 'from-blue-950 ':''}} {{$parent==1 ? 'from-red-950 ':''}} {{$parent==2 ? 'from-green-950 ':''}} {{$parent==3 ? 'from-yellow-950 ':''}} {{$parent==4 ? 'from-blue-950 ':''}} {{$parent==5 ? 'from-red-950 ':''}} {{$parent==6 ? 'from-green-950 ':''}}">
                                                <div class="border border-main_color rounded-lg p-3 bg-theme-1">
                                                    <figure class="text-center p-3">
                                                        <img src="{{$software->icon}}" width="80" height="80"
                                                             loading="lazy" fetchpriority="low" decoding="async"
                                                             alt="{{$software->title}}" class="mx-auto mb-3">
                                                        <figcaption class="text-lg font-bold text-zinc-100">
                                                            <a href="{{$software->path()}}"
                                                               title="{{__('visit :title' ,['title'=>$software->title])}}">
                                                                {{$software->title}}
                                                            </a>
                                                        </figcaption>
                                                    </figure>
                                                    @if($software->excerpt)
                                                        <p class="block text-center text-zinc-200 text-sm">
                                                            {{$software->excerpt}}
                                                        </p>
                                                    @endif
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
                            </li>
                        </ul>
                    </div>
                @endforeach
            @endif
        </section>

        {{--benefits--}}
        @if($solution->benefits && isset($solution->benefits['items']) && count($solution->benefits['items']))
            <section class="inner-container my-24">
                <h3 class="">
                    {{__('benefits of :title',['title'=>$solution->title]) }}
                </h3>
                <ul class="p gap-6 grid lg:grid-cols-2">
                    @foreach($solution->benefits['items'] as $benefit)
                        @if($benefit)
                            <li>
                                <x-benefit-item :benefit="$benefit"/>
                            </li>
                        @endif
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
    </main>
</x-client-layout>
