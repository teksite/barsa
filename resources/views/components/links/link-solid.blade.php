@props(['text' ,'href'=>null, 'title'=>null , 'icon'=>null ,'iconSize'=>32 , 'color'=>'primary'])
@php
$colors=match($color){
    'primary'=>'border border-primary-900 bg-primary-900 hover:bg-primary-950 text-white ',
    'secondary'=>'border border-secondary-600 bg-secondary-600 hover:bg-transparent text-white hover:text-secondary-700',
    'white'=>'border border-white bg-white hover:bg-transparent text-black hover:text-white',

}
 @endphp

<a href="{{$href}}" title="{{$title}}"
   {{$attributes->merge(['class'=>"$colors transition-all duration-300 ease-linear font-bold flex items-center gap-3 min-w-fit w-fit  rounded-lg pt-1 pb-0.5 px-3"])}}>
    @if($icon)
        <i class="tkicon {{$icon}} fill-none stroke-current" size="{{$iconSize}}"></i>
    @endif
    <span> {{$text}}</span>
</a>
