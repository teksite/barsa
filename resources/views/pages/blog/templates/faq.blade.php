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
                    <x-blog.last-posts :posts="$lastPosts"/>
                </aside>
                <aside class="my-6 mb-9">
                   <x-blog.demo-link />
                </aside>
            </div>
        </div>
    </div>
</x-post-layout>
