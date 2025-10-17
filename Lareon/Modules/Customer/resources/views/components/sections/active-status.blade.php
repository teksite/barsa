@props(['value'=>0 ])
@php
    $items=[
        [ 'title'=>__('no'), 'value'=>0 ],
        [ 'title'=>__('yes'), 'value'=>1 ],

    ]
@endphp
<x-lareon::box>
    <x-lareon::sections.radio name="active" :title="__('has page')" :items="$items" :value="$value ?? 0"/>
</x-lareon::box>
