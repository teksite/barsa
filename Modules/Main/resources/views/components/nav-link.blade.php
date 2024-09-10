@props(['title','href', 'icon'=>null ,'active'=>false ,'iconClass'=>'fill-none stroke-indigo-600 dark:stroke-indigo-300'])

@php
    $classes = ($active ?? false)
    ? 'bg-white dark:bg-slate-900 shadow-lg rounded-lg font-bold leading-5 text-gray-900 dark:text-gray-200 active-link actives font-bold'
    : 'font-base leading-5 text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 hover:border-gray-300';
@endphp

<li>
    <a class="py-3 w-full my-3 flex items-center gap-3 {{$classes}} {{$active ? 'active' :''}}" href="{{$href}}">
        @isset($icon)
            <i class="tkicon {{$icon}} {{$iconClass}} {{$active ? 'active' :''}}"></i>
        @endisset
        <span
            class="text-sm leading-5 text-menu {{$active ? 'font-bold text-gray-900 dark:text-gray-200' : 'font-medium text-gray-600 dark:text-gray-400'}}">
            {!! __($title) !!}
        </span>
    </a>
</li>
