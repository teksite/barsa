@props(['open' =>true,'title'=>null])

@php
    $randomSec =\Illuminate\Support\Str::random(6).rand(1000,999);
@endphp

<section class="border border-white rounded-lg bg-white dark:bg-slate-800">
    <div x-data="{open: {{$open}} }" class="transition duration-150 ease-in-out p-1">
        <button @click="open=!open" x-bind:title="open ? '{{__('close this')}}' : '{{__('open this')}}'" type="button"
                role="button" class="p-1 w-full flex items-center gap-1">
            <x-main::input-label for="acc-title-{{$randomSec}}" value="{{__($title)}}"/>
            <i :class="{'!-rotate-90':open , '!-rotate-0':!open}"
               class="tkicon angle-left ease-in-out transition-all me-0 ms-auto icon-accordion" size="9"></i>
        </button>
        <div x-show="open" x-cloak class="px-1" x-transition>
            {!! $slot ?? '' !!}
        </div>
    </div>
</section>
