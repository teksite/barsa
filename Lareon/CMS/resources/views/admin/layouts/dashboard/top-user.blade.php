<x-lareon::box>
    <figure class="flex items-center gap-1">
        <img src="{{auth()->user()->avatar ?? auth()->user()->featured_image ?? '/storage/admin/avatar-default.jpg'}}"
             alt="{{auth()->user()->name}}" width="50" height="50" loading="lazy" decoding="async" fetchpriority="low"
        class="rounded">
        <figcaption class="font-bold">{{auth()->user()->name}}</figcaption>
    </figure>
</x-lareon::box>
