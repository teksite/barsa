
<x-post-layout :post="$post" :seo="$seo">
    <main class="text x-box p-6 px-12 text blog-post" id="bodyArticle">
        <div>
            @if( $post->except)
                <div class="mb-6">
                    {!! $post->except !!}
                </div>
            @endif
            <x-blog.content-list/>
            {!! $post->body !!}
            <div class="mt-12">
                <x-blog.share :url="$post->path()" :text="$post->title" :qrcode="$svg"/>
            </div>
        </div>
    </main>
    <section class="mb-6 mt-12">
        <h2 class="text-lg">{{__('last posts')}}</h2>
        <ul class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5  lg:divide-y divide-slate-200">
            @foreach($lastPosts as $lastPost)
                <li>
                    <figure class="text-center">
                        <img src="{{$lastPost->featured_image}}" alt="{{$lastPost->title}}" width="200"
                             height="100" class="mx-auto">
                        <figcaption>
                            <a href="{{$lastPost->path()}}"
                               class="text-sm regular mx-auto text-center ">
                                {{$lastPost->title}}
                            </a>
                        </figcaption>
                    </figure>
                </li>

            @endforeach

        </ul>
    </section>
</x-post-layout>
