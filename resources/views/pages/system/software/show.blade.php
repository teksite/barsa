<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.system.solutions.software.edit',[$solution,$software])}}</x-slot>
    <main id="page-content" class="software-page">
        <x-banner.big :title="$software->title" :image="$software->banner" :breadcrumb="$software->breadcrumb()" :fixed="false" class="mb-24"/>

        {{--Introduction and Video (box)--}}
        <section class="inner-container mb-24">
            <div class="grid gap-6 xl:gap-12 xl:grid-cols-2 items-center relative bg-zinc-50 rounded-lg">
                <div class="p">
                    {!! $software->introduction !!}
                    <div class="flex flex-col md:flex-row justify-center md:justify-start items-center gap-6 mt-6">
                        <x-link.solid href="/demo-request" title="{{__('book a demo')}}" size="md">
                            {{__('request demo')}}
                        </x-link.solid>
                        <x-link.outline href="/contact-us"
                                        title="{{__('contact :title',['title'=>__(config('app.name'))])}}" size="md">
                            {{__('contact us')}}
                        </x-link.outline>
                    </div>
                </div>
                <div>
                    @if($software->featured_image)
                        <div class="text-center">
                            <img width="712" height="400" src="{{$software->featured_image}}" alt="{{$software->title}}" fetchpriority="high" loading="eager" decoding="sync" class="rounded-xl overflow-hidden border-2 bordering shadow-md">
                        </div>
                    @endif
                </div>
            </div>
        </section>
        {{--BODY--}}
        @if($software->body)
            <section class="inner-container mb-12">
                <div class="text">
                    {!! $software->body !!}
                </div>
            </section>
        @endif
        <section class="bg-theme-3">
            <div class="inner-container relative lg:grid lg:gap-x-3 lg:grid-cols-5 xl:grid-cols-1 pt-12 mb-24">
                <span class="h2 block text-center mb-6 text-primary-900">
                   {{$software->video['title'] ?? __('one step ahead')}}
                </span>
                <div class="lg:col-span-3 mb-0 mx-auto">
                   <video src="{{$software->video['video'] ?? '/uploads/images/software/sotware.mp4'}}" poster="{{$software->video['image'] ?? '/uploads/images/software/software.jpg'}}" muted autoplay loop width="900" height="601"></video>
                </div>
            </div>
        </section>

        {{--advantages--}}
        @if(!empty($software->advantages['items'] ?? []))
            <x-software.list-section :items="$software->advantages['items'] ?? []" :dark="true">
                <x-slot:title>
                    <div class="mb-12 relative">
                        <h2 class="text-center text-zinc-100 relative z-10">
                            {{__('advantages of')}}
                            <span class="text-second_color">
                                    {{$software->title}}</span>
                            {{__(config('app.name'))}}
                        </h2>

                        <span
                            class=" text-center text-2xl  text-zinc-500 hidden md:block mt-6">
                            {!! $software->advantages['title'] !!}
                        </span>
                    </div>
                </x-slot:title>
            </x-software.list-section>
        @endif

        <div class="bg-zinc-100 py-24">
            <x-software.demo :pageTitle="$software->title"/>
        </div>

        {{--benefits--}}
        @if(!empty($software->benefits['items'] ?? []))
            <section class="inner-container my-24">
                <div class="grid gap-12 xl:grid-cols-2">
                    <div>
                        <h3 class="mb-9">
                            {{__('benefits of :title' ,['title'=>$software->title])}}
                        </h3>
                        <ul class="p space-y-6">
                            @foreach($software->benefits['items'] as $benefit)
                                @if($benefit)
                                    <li>
                                        <x-benefit-item :benefit="$benefit"/>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                    <div>
                        @if(isset($software->benefits['image']))
                            <div class="sticky top-0">
                                <img src="{{$software->benefits['image']}}" alt="{{__('benefits of :title' ,['title'=>$software->title])}}" width="450" height="450" fetchPriority="low" decoding="async" loading="lazy" class="w-full h-auto mx-auto">
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        @endif

        {{--features--}}
        @if(!empty($software->properties['items'] ?? []))
            <section class="inner-container my-12">
                <div class="grid gap-12 xl:grid-cols-2">
                    <div class="xl:order-2 ">
                        <h3 class="mb-9">
                            {{__('list of some features of the :title',['title'=>$software->title])}}
                        </h3>
                        <div x-data="{ showAll: false }" id="features-list-items" aria-labelledby="show-features-list-items">
                            <ul class="p list-inside">
                                @foreach($software->properties['items'] as $property)
                                    @if($property)
                                        <li class="flex items-start justify-start gap-3 text-sm {{ $loop->index > 15 ? 'hidden' : '' }}"
                                            :class="{ 'hidden': !showAll && {{ $loop->index }} > 15 }"
                                            itemscope itemtype="http://schema.org/ListItem">
                                            <i class="tkicon fill-none stroke-second_color w-12" data-icon="tick-double" size="18"></i>
                                            <span itemprop="name">{{ $property }}</span>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                            @if(count($software->properties['items']) > 15)
                                <button id="show-features-list-items" :aria-expanded="showAll"
                                        aria-controls="features-list-items" aria-label="نمایش همه ویژگی‌ها"
                                        x-show="!showAll"
                                        @click="showAll = true; $el.parentNode.setAttribute('aria-expanded', 'true');"
                                        class="mt-3 text-blue-600">
                                    {{__('more')}}
                                </button>
                            @endif

                            <p class="mt-6 {{ $software->properties['items'] > 15 ? 'hidden' : '' }}"
                               :class="{ 'hidden': !showAll && {{ count($software->properties['items']) }} > 15 }">
                                {!! __('to inform about other features of the :title, you can contact the sales department through the paths provided on the :link page',['title'=>$software->title ,'link'=>'<a href="/contact-us" target="_blank" title="'.__('see the communication ways with Barsa Novin Ray').'">
                                '.__('contact us').'</a>']) !!}.

                            </p>
                        </div>

                    </div>
                    <div class="xl:order-1 mb-24">
                        @if(isset($software->properties['image']))
                            <div class="sticky top-0">
                                <img src="{{$software->properties['image']}}" alt="{{__('benefits of work by :title',['title'=>$software->title])}}"
                                     width="450" height="450" fetchPriority="low" decoding="async" loading="lazy" class="w-full h-auto">
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        @endif

        {{--FAQ--}}
        @if($software->faq)
            <hr class="border-slate-300 inner-container">
            <x-faq.section :faq="$software->faq"/>
        @endif


        {{--CUSTOMERS--}}
        <x-software.customers/>

        {{--article and posts --}}
        @if($software->article_id || $software->category_id)
            <section class="inner-container py-12">
                {{--Article--}}
                @if($software->article_id)
                    <x-reveal :instance="$software"/>
                @endif
                {{--relative posts (category) --}}
                @if($software->category_id && $software->postCategory->posts->count())
                    <div class="">
                        <div class="mb-12 flex items-center gap-2">
                            <h2 class="min-w-fit !mb-0">
                                {{__('related :title',['title'=>__('posts')])}}
                            </h2>
                            <hr class="w-full border-zinc-200">
                            <a href="{{route('blog.posts.index')}}?categories={{$software->postCategory->title}}#posts"
                               class="text-blue-600 text-sm min-w-fit">
                                {{__('all related :title',['title'=>__('posts')])}}
                            </a>
                        </div>
                        <ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-4" role="list">
                            @foreach($software->relatedPostByCategory(4) as $post)
                                <li role="listitem">
                                    <article
                                        class="group bg-gray-50 rounded-lg overflow-hidden h-full flex flex-col justify-between border border-slate-200 shadow relative"
                                        role="article">
                                        <header class="mb-1">
                                            <img src="{{$post->featured_image}}" alt="{{$post->title}}"
                                                 width="400" height="200"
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

    </main>
</x-client-layout>
