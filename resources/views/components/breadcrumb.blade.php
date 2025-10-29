@props(['items' => [], 'home' => true])

@if(count($items))
    <nav
        aria-label="Breadcrumb"
        {!! $attributes->merge(['class' => 'font-medium breadcrumb flex flex-wrap items-center gap-x-2 gap-y-1 text-sm']) !!}
        itemscope
        itemtype="https://schema.org/BreadcrumbList"
    >
        <ol class="flex flex-wrap items-center gap-x-2 gap-y-1">
            @if($home)
                <li
                    class="breadcrumb-item flex items-center gap-2 after:content-['/'] after:text-slate-300 last:after:content-none"
                    itemprop="itemListElement"
                    itemscope
                    itemtype="https://schema.org/ListItem"
                >
                    <a
                        href="/"
                        itemprop="item"
                        class="flex items-center gap-1 hover:text-second_color transition-colors duration-200"
                    >
                        <i class="tkicon stroke-current" size="18" data-icon="home"></i>
                        <span itemprop="name">{{ __('home page') }}</span>
                    </a>
                    <meta itemprop="position" content="1"/>
                </li>
            @endif

            @foreach($items as $title => $url)
                <li
                    class="breadcrumb-item flex items-center gap-2 after:content-['/'] after:text-slate-300 last:after:content-none"
                    itemprop="itemListElement"
                    itemscope
                    itemtype="https://schema.org/ListItem"
                >
                    @if(!$loop->last)
                        <a
                            href="{!! $url !!}"
                            itemprop="item"
                            class="flex items-center gap-1 hover:text-second_color transition-colors duration-200"
                        >
                            <span itemprop="name">{{ $title }}</span>
                        </a>
                    @else
                        <span
                            itemprop="name"
                            aria-current="page"
                            class="text-slate-400 cursor-default"
                        >
                            {{ $title }}
                        </span>
                    @endif
                    <meta itemprop="position" content="{{ $home ? $loop->index + 2 : $loop->index + 1 }}"/>
                </li>
            @endforeach
        </ol>
    </nav>
@endif
