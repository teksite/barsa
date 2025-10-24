@props([
    'href' => null,
    'color' => null,
    'value' => null,
    'size' => 'xs',
])

@php
    $classGroup = match (true) {
        in_array($color, ['zinc']) => 'bg-zinc-600 text-zinc-50 hover:bg-zinc-900',
        in_array($color, ['red', 'danger']) => 'bg-red-600 text-zinc-50 hover:bg-red-900',
        in_array($color, ['green', 'create']) => 'bg-green-600 text-zinc-50 hover:bg-green-900',
        in_array($color, ['blue', 'update']) => 'bg-blue-600 text-zinc-50 hover:bg-blue-900',
        in_array($color, ['yellow', 'warning']) => 'bg-yellow-500 text-zinc-50 hover:bg-yellow-900',
        in_array($color, ['teal', 'index']) => 'bg-teal-600 text-zinc-50 hover:bg-teal-900',
        in_array($color, ['secondary']) => 'bg-secondary_color text-zinc-50 hover:bg-secondary_color_darker ',
        default => 'bg-main_color text-zinc-50 hover:bg-main_color hover:text-zinc-50 hover:bg-main_color_darker ',
    };

    $sizeClass = match ($size) {
        'xs' => 'text-xs px-2 py-1 rounded-md',
        'sm' => 'text-sm px-2 py-1 rounded-md',
        'lg' => 'text-lg px-5 py-3 rounded-xl',
        'xl' => 'text-xl px-6 py-4 rounded-2xl font-semibold',
        default => 'text-sm px-3 py-2 rounded-lg',
    };
@endphp

<a href="{{ $href }}"
    {{ $attributes->merge(['class' => "solid_link transition-all duration-300 font-medium inline-flex items-center justify-center $classGroup $sizeClass"]) }}
>
    {!! $value ?? $slot ?? '' !!}
</a>
