<x-post-layout :post="$post" :seo="$seo">
    <div class="grid gap-6 md:grid-cols-3 xl:grid-cols-4 mb-12">
        <main class="md:col-span-3 lg:col-span-2 xl:col-span-3 text blog-post" id="bodyArticle">
            <div class="x-box py-3 px-6  ">
                @if( $post->except)
                    <div class="mb-6">
                        {!! $post->except !!}
                    </div>
                @endif
                <x-blog.content-list/>
                {!! $post->body !!}

            </div>
           <div>
               <x-faq.section :faq="$extra['faq'] ?? []" class="mt-12"/>
               <div class="mt-12">
                   <x-blog.share :url="$post->path()" :text="$post->title" :qrcode="$svg"/>
               </div>
           </div>
        </main>

        <div class=" md:col-span-3 lg:col-span-1 xl:grid-cols-1">
            <div class="sticky top-6">
                <aside class="x-box mb-6">
                    <h2 class="text-lg !mb-1">
                        {{__('last posts')}}
                    </h2>
                    <hr class="my-3">
                    <ul class="grid gap-3 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-1 divide-y divide-slate-200">
                        @foreach($lastPosts as $lastPost)
                            <li class="py-3">
                                <figure class="flex flex-col items-center gap-1">
                                    <img src="{{$lastPost->featured_image}}" alt="{{$lastPost->title}}"
                                         width="200" height="100" fetchpriority="low" loading="lazy"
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
                <aside class="my-6 mb-9">
                    <x-box class="relative p-6 ">
                        <h5 class="text-sm bg-white px-3 py-1 absolute start-1.5 -top-5 z-10 border border-transparent rounded shadow">
                            {{__('request demo')}}
                        </h5>
                        <x-link.outline href="/demo-request" class="flex items-center gap-2 w-full" size="md">
                            <i class="tkicon fill-none stroke-current" size="32" data-icon="demo"></i>
                            {{__('form link')}}
                        </x-link.outline>
                    </x-box>
                </aside>
            </div>
        </div>
    </div>
</x-post-layout>
