<x-lareon::panel-layout>
    <section class="grid sm:grid-cols-2 lg:grid-cols-3 items-start gap-6">
        @foreach($views as $view)
            <div class="masonry-item p-3 rounded-xl border-2 border-dashed border-zinc-300">
                @include($view)
            </div>
        @endforeach
    </section>
</x-lareon::panel-layout>
