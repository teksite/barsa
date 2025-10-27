@props(['video'=>null ,'poster'=>null , 'type'=>'mp4' , 'srcSets'=>[] ,'checkNext'=>false ])
@php
$videoType=match ($type){
    'mp4'=>'video/mp4',
    'm3u8'=>'application/x-mpegURL'

};
@endphp
@if($video)
    <div class="video-js-box vim-css">
        <video {{$attributes->merge(['class'=>'video-js aspect-video block w-full h-auto'])}} poster="{{$poster}}" data-type="{{$type}}"
               {{$checkNext ? 'data-check-next' :''}}>
            <source src="{{$video}}" type="{{$videoType}}">
            @if(config($srcSets))
                @foreach($srcSets as $src)
                    <source type="{{$src['type'] ?? ''}}" src="{{$src['src']}}">
                @endforeach
            @endif
            <p class="vjs-no-js">
                {{__('active your JavaScript in your browser')}}
            </p>
        </video>
    </div>
@endif
