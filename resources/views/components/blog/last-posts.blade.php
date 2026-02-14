@props(['posts'=>[]])
<div>
    <h2 class="text-lg !mb-1">
        {{__('last posts')}}
    </h2>
    <hr class="my-3">
    <ul class="grid gap-3 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-1 divide-y divide-slate-200">
        @foreach($posts as $lastPost)
            <li class="py-3">
                <figure class="flex flex-col items-center gap-1">
                    <img src="{{$lastPost->featured_image}}" alt="{{$lastPost->title}}"
                         width="200" height="100" fetchpriority="low" loading="lazy"
                         decoding="async">
                    <figcaption class="text-center">
                        <a href="{{$lastPost->path()}}" class="text-sm">
                            {{$lastPost->title}}
                        </a>
                    </figcaption>
                </figure>
            </li>
        @endforeach
    </ul>
</div>
