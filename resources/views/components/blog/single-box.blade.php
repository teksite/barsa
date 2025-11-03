@props(['post'=>null])

@if($post)
    <article
        class="group bg-gray-50 rounded-lg overflow-hidden h-full flex flex-col justify-between border border-slate-200 shadow relative"
        role="article">
        <header class="mb-1">
            <img src="{{$post->featured_image}}" alt="{{$post->title}}" width="400" height="200" loading="lazy" fetchpriority="low" decoding="async">
            <h3 class="text-sm !my-3 text-center px-3">
                <a href="{{$post->path()}}">
                    {{$post->title}}
                </a>
            </h3>
        </header>
        <footer class="flex items-center justify-end px-3 py-1">
            <a href="{{$post->path()}}" class="regular text-xs ">
                {{__('read')}}
            </a>
        </footer>
        <span
            class="bottom-0 start-0 w-3/4 h-16 rounded-full group-hover:bg-primary-600 absolute duration-300 ease-linear bg-gray-200 translate-x-1/2 translate-y-1/2"></span>
        <span
            class="w-full h-1 bottom-0 inset-x-0 absolute group-hover:bg-primary-600 transition-all duration-300 ease-linear bg-gray-200"></span>
    </article>
@endif
