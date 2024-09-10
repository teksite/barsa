@props(['href' ,'title', "icon"=>null , 'iconClass'=>'stroke-current'])
@php
    if($href == request()->fullUrl()){
        $classHref = "border border-slate-200 shadow inline-block py-1 px-3 rounded-lg p text-base bg-slate-200";
    }else{
        $classHref="border border-slate-200 shadow inline-block py-1 px-3 rounded-lg p text-base";

    }

@endphp
<a href="{{$href}}" {{$attributes->merge(['class'=>"$classHref"])}} title="{{$title}}">
    @if($icon)
        <i class="tkicon {{$icon}} {{$iconClass}} fill-none"></i>
    @endif
    @if($title)
        {{$title}}
    @endif
</a>


