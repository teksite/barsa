<x-lareon::admin-layout>
    <section id="masonry" class="masonry">
        @foreach($views as $view)
            <div class="masonry-item p-3 rounded-xl border-2 border-dashed border-zinc-300">
                @include($view)
            </div>
        @endforeach
    </section>


</x-lareon::admin-layout>
