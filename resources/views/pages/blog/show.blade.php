<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.blog.posts.edit',$post)}}</x-slot>
    <article class="">
        <div class="inner-container-wide my-12">
            <h1>
                {{$post->title}}
            </h1>
            <x-breadcrumb :items="$post->breadcrumb()" class="p -mt-3 mb-6"/>
            <header class="mb-12">
                @if($post->featured_image)
                    <div class="">
                        <img src="{{$post->featured_image}}" alt="{{$post->title}}" width="1200" height="900"
                             id="primaryImage" class="rounded w-full object-cover" fetchpriority="high" decoding="sync"
                             loading="eager">
                    </div>
                @endif
                <div class="bordering rounded-lg mt-3 p-3">
                    <ul class="p p-3 space-y-3 md:columns-2 xl:columns-4">
                        <li class="flex items-center gap-3">
                                <span class="inline-flex items-center gap-1">
                                    <i class="tkicon fill-none stroke-gray-400 calender" size="20" data-icon="user"></i>
                                    {{__('author')}} :
                                </span>
                            <span class="text text-sm">
                                {{$post->user->nickname ?? $post->user->name}}
                            </span>
                        </li>
                        <li class="flex items-center gap-3">
                                 <span class="inline-flex items-center gap-1">
                                    <i class="tkicon fill-none stroke-gray-400 calender" size="20"
                                       data-icon="calender"></i>
                                    {{__('published date')}} :
                                </span>
                            <span class="text" dir="ltr">
                                    {{dateAdapter($post->published_at ?? $post->created_at  ,'Y-m-d')}}
                                </span>
                        </li>
                        <li class="flex items-center gap-3">
                                <span class="inline-flex items-center gap-1">
                                    <i class="tkicon fill-none stroke-gray-400" size="20" data-icon="folder-open"></i>
                                    {{__('categories')}}:
                                </span>
                            {{$post->categories->pluck('title')->implode(', ')}}
                        </li>
                        <li class="flex items-center gap-3">
                               <span class="inline-flex items-center gap-1">
                                    <i class="tkicon fill-none stroke-gray-400" size="20" data-icon="tag"></i>
                                    {{__('tags')}}:
                                </span>
                            @foreach($post->tags as $tag)
                                <a href="{{route('search',['s'=>$tag->title , 'in'=>'posts'])}}"
                                   class="text-sm text underline decoration-dotted underline-offset-3 hover:decoration-solid">
                                    {{$tag->title}}
                                </a>
                                {{$loop->last ? '': ','}}
                            @endforeach
                        </li>
                    </ul>
                </div>
            </header>

            <div class="grid gap-6 md:grid-cols-3 xl:grid-cols-4 mb-12">
                <main class="x-box p-6 px-12  md:col-span-3 lg:col-span-2 xl:col-span-3 p blog-post" id="bodyArticle">
                    <div>
                        @if( $post->except)
                            <div class="mb-6">
                                {!! $post->except !!}
                            </div>
                        @endif
                        <x-blog.content-list/>
                        {!! $post->body !!}
                        @if($post->has_demo)
                            <x-software.demo-posts/>
                        @endif
                            <x-blog.form :instance="$post->getFile('file')"/>
                    </div>
                </main>
                <div class=" md:col-span-3 lg:col-span-1 xl:grid-cols-1">
                    <div class="sticky top-6">
                        <div class=" p-3">
                            <aside class="mb-6 x-box">
                                <h2 class="text-lg !mb-1">
                                    {{__('last posts')}}
                                </h2>
                                <hr class="my-3">
                                <ul class="grid gap-3 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-1 divide-y divide-slate-200">
                                    @foreach($lastPosts as $lastPost)
                                        <li class="py-3">
                                            <figure class="flex flex-col items-center gap-1">
                                                <img src="{{$lastPost->featured_image}}" alt="{{$lastPost->title}}"
                                                     width="100" height="50" fetchpriority="low" loading="lazy"
                                                     decoding="async">
                                                <figcaption class="text-center">
                                                    <a href="{{$lastPost->path()}}" class="link-regular text-sm">
                                                        {{$lastPost->title}}
                                                    </a>
                                                </figcaption>
                                            </figure>
                                        </li>

                                    @endforeach

                                </ul>
                            </aside>
                        </div>
                        <aside class="my-12 mb-6">
                            <div class="border-2 border-slate-200 rounded-lg p-3 relative bg-slate-50">
                                <h5 class="text-sm bg-slate-50 px-3 py-1 absolute start-1.5 -top-5 z-10 border border-transparent rounded">
                                    {{__('request demo')}}
                                </h5>
                                <x-link.outline href="/demo-request" class="flex items-center gap-6 " size="md">
                                    <i class="tkicon fill-none stroke-current" size="32" data-icon="demo"></i>
                                    {{__('form link')}}
                                </x-link.outline>
                            </div>
                        </aside>
                    </div>
                </div>
            </div>
            <x-blog.share :url="$post->path()" :text="$post->title" :qrcode="$svg"/>
            {{--                <x-comment.comment-section :model="$post"/>--}}
        </div>
    </article>
</x-client-layout>
