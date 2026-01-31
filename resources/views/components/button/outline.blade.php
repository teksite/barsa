@props([
    'color' => null,
    'value' => null,
    'size' => 'xs',
])

@php
    $classGroup = match (true) {
        in_array($color, ['zinc-light']) => 'border-zinc-300 text-zinc-300 hover:bg-zinc-300 hover:text-zinc-50',
        in_array($color, ['zinc']) => 'border-zinc-600 text-zinc-600 hover:bg-zinc-600 hover:text-zinc-50',
        in_array($color, ['white']) => 'border-white text-white hover:bg-white hover:text-zinc-900',
        in_array($color, ['red', 'danger']) => 'border-red-600 text-red-600 hover:bg-red-600 hover:text-zinc-50',
        in_array($color, ['green', 'create']) => 'border-green-600 text-green-600 hover:bg-green-600 hover:text-zinc-50',
        in_array($color, ['blue', 'update']) => 'border-blue-600 text-blue-600 hover:bg-blue-600 hover:text-zinc-50',
        in_array($color, ['yellow', 'warning']) => 'border-yellow-500 text-yellow-600 hover:bg-yellow-500 hover:text-zinc-50',
        in_array($color, ['teal', 'index']) => 'border-teal-600 text-teal-600 hover:bg-teal-600 hover:text-zinc-50',
        in_array($color, ['secondary']) => 'border-secondary_color text-secondary_color hover:bg-secondary_color hover:text-zinc-50',
        default => 'border-main_color text-main_color hover:bg-main_color hover:text-zinc-50',
    };

    $sizeClass = match ($size) {
        'xs' => 'text-xs px-2 py-1 rounded-md',
        'sm' => 'text-sm px-2 py-1 rounded-md',
        'lg' => 'text-lg px-5 py-3 rounded-xl',
        'xl' => 'text-xl px-6 py-4 rounded-2xl font-semibold',
        default => 'text-sm px-3 py-2 rounded-lg',
    };
@endphp

<button
    {{ $attributes->merge(['class' => "outline_button outline-none border transition-all duration-300 font-medium inline-flex items-center justify-center $classGroup $sizeClass"]) }}>
    {!! $slot !!}
</button>
