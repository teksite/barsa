@php use Modules\Widget\Models\Widget; @endphp
@props(['label'])
@php
    $widget=Widget::query()->firstWhere('label' , $label);
@endphp
@if(!!$widget)
    <div class="widget-container" id="widget-{{$widget->label}}-container">
        {!! $widget->body !!}
    </div>
@else
    no widget
@endif
