<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.solutions.software.edit',[$solution,$software])}}</x-slot>
    <main id="page-content" class="about-page">
        <x-banner.big :title="$software->title" :image="$software->banner" :breadcrumb="$software->breadcrumb()" :fixed="false"/>
        {{--Introduction and Video (box)--}}
        <section class="inner-container py-24">
            <x-box class="grid gap-6 xl:gap-24 xl:grid-cols-2 items-center relative">
                <div class="p">
                    {!! $software->introduction !!}
                </div>
                <div>
                    <div class="xl:-me-24 2xl:-mt-24 ">
                        @if($software->featured_image)
                            <div class="text-center">
                                <img width="712" height="400" src="{{$software->featured_image}}" alt="{{$software->title}}" fetchpriority="high" loading="eager" decoding="sync"
                                     class="rounded-xl overflow-hidden border-2 border-slate-200 shadow-md shadow-slate-500">
                            </div>
                        @endif
                    </div>

                    <div class="flex items-center justify-center xl:-me-24 mt-6 gap-6">
                        <x-link.solid href="/demo-request" text="{{__('request a demo')}}" title="{{__('book a demo')}}"/>
                        <x-link.hollow href="/contact-barsa" text="{{__('contact us')}}" title="{{__('contact :title',['title'=>__(config('app.name'))])}}" class=""/>
                    </div>
                </div>
                <i class="tkicon fill-gray-200  absolute -z-10 -start-6 -bottom-6 hidden md:block" data-icon="circle-texture" size="67"></i>
                <i class="tkicon fill-gray-200  absolute -z-10 -end-6 -top-6 2xl:-end-24 2xl:-top-14 hidden md:block" data-icon="circle-texture" size="67"></i>
            </x-box>
        </section>
        {{--BODY--}}
        @if($software->body)
            <section class="inner-container mb-24">
                <div class="p">
                    {!! $software->body !!}
                </div>
            </section>
        @endif
        <section class="bg-theme-3">
            <div class="inner-container relative lg:grid lg:gap-x-3 lg:grid-cols-5 xl:grid-cols-1 py-24">
                <span class="h2 block text-center mb-6 text-primary-900">
                   {{__('one step ahead')}}
                </span>
                <div class="lg:col-span-3 mb-0 mx-auto mt-12">
                    @if($software->video)
                        <video src="{{$software->video}}" poster="/uploads/images/software/software.jpg" muted autoplay loop width="900" height="601"></video>
                    @else
                    <video src="/uploads/images/software/sotware.mp4" poster="/uploads/images/software/software.jpg" muted autoplay loop width="900" height="601"></video>
                    @endif

                </div>
            </div>
        </section>
        {{--advantages--}}
        @if($software->features && isset($software->features->toArray()['items']) && count($software->features->toArray()['items']))
            <section class="bg-zinc-900">
                <div class="bg-repeat bg-contain md:bg-theme-4 py-24">
                    <div class=" w-11/12 max-w-screen-2xl mx-auto ">
                        <div class="mb-12 relative">
                            <h2 class="text-gray-200 text-center">
                                {{__('advantages of')}} <span
                                    class="text-secondary-600">{{$software->title}}</span> {{__(config('app.name'))}}
                            </h2>
                            <span class="text-2xl text-center text-gray-200 opacity-25 block mt-6">
                            {!! $software->features['title'] !!}
                        </span>
                        </div>
                        <div x-data="{open:false}">
                            <ul class="grid gap-12 md:grid-cols-2 xl:grid-cols-3 items-stretch" id="advantages-list" role="list">
                                @foreach($software->features->toArray()['items'] as $feature)
                                    @if($feature['title'] && $feature['content'])
                                        <li x-data="{item:{{$loop->index}}}" class="{{$loop->index > 5 ? 'hidden' : ''}} advantages-item transition-all duration-300 ease-linear" :class="{'hidden' : item > 5 && !open}"
                                            role="listitem" data-aos="zoom-in" >
                                            <div
                                                class="border border-slate-200 rounded-lg p-6 h-full flex flex-col justify-between gap-3">
                                                <div>
                                                    <h3 class="text-white">
                                                        {{$feature['title']}}
                                                    </h3>
                                                    <div class="text-light">
                                                        {!! $feature['content'] !!}
                                                    </div>
                                                </div>
                                                @isset($feature['image'])
                                                    <img src="{{$feature['image']}}" width="500" height="120"
                                                         alt="{{$feature['title']}}"
                                                         class="w-full h-auto rounded-lg shadow-zinc-950 shadow-md">
                                                @endisset

                                            </div>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                            @if(isset($software->features->toArray()['items']) && count($software->features->toArray()['items']) > 6)
                                <div class="text-center mt-12">
                                    <button type="button" role="button" id="reveal-advantages-list" aria-controls="advantages-list" :class="open ? 'hidden' : ''" @click="open=!open"
                                            class="px-6 py-3 font-semibold text-sm rounded-md shadow-sm ring-2 ring-offset-4 ring-zinc-600 ring-offset-zinc-900 bg-zinc-800 text-gray-200 border-transparent inline-flex gap-1 justify-center items-center fill-none stroke-white">
                                        {{__('more items')}}
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </section>
        @endif

        <div class="bg-slate-50 py-24">
            <div class="inner-container grid gap-6 lg:grid-cols-2 xl:grid-cols-3 items-center">

                <div class="lg:col-span-2 xl:col-span-1">
                    <p class="text-xl font-bold xl:pe-12 text-primary-900 leading-10">
                        افتخار می‌کنیم که خدمات ما، به استانداردهای مشتریان بزرگمان پاسخ می‌دهد. اعتماد و درخشش نام
                        بزرگتان در لیست مشتریان برسا، نقطه قوت ماست.
                    </p>
                </div>
                <div class=" rounded-lg relative overflow-hidden">
                    <div class="text-center">
                             <span class="h2 block text-center">
                                {{__('trusted by +1000 organizations')}}
                             </span>
                        <img src="/uploads/images/software/customers-icon.png" alt=" {{__('trusted by +1000 organizations')}} - {{$software->title}}"
                             width="100" height="100" class="my-6 mx-auto relative z-10"
                             fetchpriority="auto" decoding="async" loading="lazy">
                        <p class="relative z-10 text-center">
                            {{__('By providing various services and fast support, Barsa has been able to attract the opinion of a large number of organizations')}}.
                        </p>
                    </div>
                    <div class="flex justify-center">
                        <x-link.slide href="{{route('customers.index')}}" text="{{__('opinion of customers')}}" class="text-sm min-w-fit w-24 text-center"/>
                    </div>
                </div>

                <div class=" rounded-lg relative overflow-hidden">
                    <div class="">
                            <span class="h2 block text-center">
                                {{__('challenge us')}}
                            </span>
                        <img src="/uploads/images/software/challenge-icon.png"
                             alt=" {{__('book a demo')}} - {{$software->title}}" width="100" height="100" class="my-6 mx-auto relative z-10" fetchpriority="auto" decoding="async" loading="lazy">

                        <p class="relative z-10 text-center">
                            {{__('click on the button below to see all the features of the :title and to set the time of the demo',['title'=>$software->title])}}
                        </p>
                    </div>
                    <div class="flex justify-center">

                        <x-link.slide href="/demo-request" text="{{__('book a demo')}}" class="text-sm min-w-fit w-24 text-center"/>
                    </div>
                </div>
            </div>
        </div>

        {{--benefits--}}
        @if($software->benefits && isset($software->benefits->toArray()['items']) && count($software->benefits->toArray()['items']))
            @php($benefits = $software->benefits->toArray())
            <section class="inner-container my-24">
                <div class="grid gap-12 xl:grid-cols-2">
                    <div>
                        <h3 class="">
                            {{__('benefits of :title' ,['title'=>$software->title])}}
                        </h3>
                        <ul class="p space-y-6">
                            @foreach($benefits['items'] as $benefit)
                                @if(empty($benefit['title'])) @continue @endif
                                    <li>
                                       <x-benefit-item :benefit="$benefit"/>
                                    </li>
                            @endforeach
                        </ul>
                    </div>
                    <div>
                        @if(isset($benefits['image']) && $benefits['image'])
                            <div class="sticky top-0" data-aos="fade-right"  data-aos-offset="300">

                            <img src="{{$benefits['image']}}" alt="{{__('benefits of :title' ,['title'=>$software->title])}}" width="450"
                                 height="450" fetchPriority="low" decoding="async" loading="lazy"
                                 class="w-full h-auto mx-auto">
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        @endif

        {{--features--}}
        @if($software->properties && isset($software->properties->toArray()['items']) && count($software->properties->toArray()['items']))
            @php($properties = $software->properties->toArray())
            <section class="inner-container my-24">

                <div class="grid gap-12 xl:grid-cols-2">
                    <div class="xl:order-2 ">
                        <h3 class="">
                            {{__('a list of some features of the :title',['title'=>$software->title])}}
                        </h3>
                        <div x-data="{ showAll: false }" id="features-list-items" aria-labelledby="show-features-list-items">
                            <ul class="p">
                                @foreach($properties['items'] as $property)
                                    @if($property['title'])
                                        <li class="flex items-start justify-start gap-3 {{ $loop->index > 15 ? 'hidden' : '' }}"
                                            :class="{ 'hidden': !showAll && {{ $loop->index }} > 15 }"
                                            itemscope itemtype="http://schema.org/ListItem">
                                            <i class="tkicon fill-none stroke-secondary-600 w-12" data-icon="tick-double" size="18"></i>
                                            <span itemprop="name">{{ $property['title'] }}</span>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                            @if(count($properties['items']) > 15)
                                <button id="show-features-list-items" :aria-expanded="showAll" aria-controls="features-list-items" aria-label="نمایش همه ویژگی‌ها"
                                    x-show="!showAll" @click="showAll = true; $el.parentNode.setAttribute('aria-expanded', 'true');"
                                    class="mt-3 text-blue-600">
                                    {{__('more')}}
                                </button>
                            @endif

                            <p class="mt-6 {{ count($properties['items']) > 15 ? 'hidden' : '' }}" :class="{ 'hidden': !showAll && {{ count($properties['items']) }} > 15 }">
                                {!! __('to inform about other features of the :title software, you can contact the sales department through the paths provided on the ":link" page',['title'=>$software->title ,'link'=>'<a href="/contact-us" target="_blank" class="regular" title="'.__('see the communication ways with Barsa Novin Ray').'">
                                '.__('contact us').'</a>']) !!}.

                            </p>
                        </div>

                    </div>
                    <div class="xl:order-1 mb-24">
                        @if(isset($properties['image']) && $properties['image'])
                         <div class="sticky top-0" data-aos="fade-left"  data-aos-offset="300">
                             <img src="{{$properties['image']}}" alt="مزایای کار با {{ $software->title }}" width="450"
                                  height="450" fetchPriority="low" decoding="async" loading="lazy" class="w-full h-auto">
                         </div>
                        @endif
                    </div>
                </div>
            </section>
        @endif

        {{--article and posts --}}
        @if($software->article_id || $software->category_id)
        <section class="inner-container mb-12 py-12">
            {{--Article--}}
            @if($software->article_id)
                <x-reveal :instance="$software"/>
            @endif
            {{--relative posts (category) --}}
            @if($software->category_id && $software->postCategory->posts->count())
                <div class="">
                    <div class="mb-12 flex items-center">
                        <h2 class="min-w-fit !mb-0">
                            {{__('relative posts')}}
                        </h2>
                        <hr class="w-full">
                        <a href="{{route('posts.index')}}#posts"
                           class="text-blue-600 text-sm min-w-fit">
                            {{__('all relative :title',['title'=>__('posts')])}}
                        </a>
                    </div>
                    <ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-4" role="list">
                        @foreach($software->postCategory->posts->take(4) as $post)
                            <li role="listitem">
                                <article
                                    class="group bg-gray-50 rounded-lg overflow-hidden h-full flex flex-col justify-between border border-slate-200 shadow relative"
                                    role="article">
                                    <header class="mb-1">
                                        <img src="{{$post->featured_image}}" alt="{{$post->title}}" class="aspect-3/2"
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
        <x-faq.section :faq="$software->faq"/>
    </main>
</x-client-layout>
