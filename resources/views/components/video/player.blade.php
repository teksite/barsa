@props(['video'=>null ,'poster'=>null , 'type'=>'mp4' ])
@php
$videoType=match ($type){
    'mp4'=>'video/mp4',
    'm3u8'=>'application/x-mpegURL'

};
@endphp
@if($video)
    <div class="video-js-box vim-css">
        <video {{$attributes->merge(['class'=>'video-js aspect-video block w-full h-auto'])}} poster="{{$poster}}">
            <source src="{{$video}}" type="{{$videoType}}">
            <p class="vjs-no-js">
                {{__('active your JavaScript in your browser')}}
            </p>
        </video>
    </div>
@endif
