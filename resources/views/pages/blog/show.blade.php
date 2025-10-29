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
                        <img src="{{$post->featured_image}}" alt="{{$post->title}}" width="1200" height="900" id="primaryImage" class="rounded w-full object-cover" fetchpriority="high" decoding="sync" loading="eager">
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
            @includeWhen($post->template===null,'pages.blog.templates.aside-left')
            @includeWhen($post->template==='one-column','pages.blog.templates.one-column')

            @if($post->has_demo)
                <x-software.demo-posts/>
            @endif
            {{-- <x-blog.form :instance="$post->getFile('file')"/> --}}
            {{-- <x-comment.comment-section :model="$post"/> --}}
        </div>
    </article>
</x-client-layout>
