@props(['active'=>false,  'icon'=>'circle'])

@php
    $classes = ($active ?? false)
    ? 'font-bold leading-5 text-gray-900 dark:text-gray-200 active-link actives'
    : 'font-base leading-5 text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 hover:border-gray-300';
@endphp

<li class="relative">
    <a {{ $attributes->merge(['class' => "$classes text-sm flex gap-3 w-full items-center px-1 py-2 transition duration-150 ease-in-out"]) }}>
        @if($icon)
            <i class="relative z-10 tkicon {{$icon}} {{$active ? '!fill-gray-800 dark:fill-gray-200 active': 'fill-none stroke-slate-400 dark:stroke-slate-50'}}" size="12"></i>
        @endif
        {{ $slot }}
    </a>
    <span class="absolute h-[1.75rem] z-0 w-0.5 bg-slate-200 -top-4 start-2"></span>
</li>
