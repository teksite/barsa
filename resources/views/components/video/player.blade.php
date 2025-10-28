@props(['src' => null, 'poster' => null, 'type' => 'mp4', 'srcSets' => [], 'checkUrl' => null ,'videoId'=>null])

@php
    $videoType = match ($type) {
        'm3u8' => 'application/x-mpegURL',
        default => 'video/mp4'
    };


@endphp
@if($src)
        <video data-resolver="{{$videoId}}"
            {{$attributes->merge(['class'=>"video-js w-full h-auto aspect-video"])}}
            poster="{{ $poster }}"
            data-type="{{ $type }}"
            {{ $checkUrl ? 'data-check-url='.$checkUrl : '' }}
            data-token="{{csrf_token()}}"
            controls
        >
            <source src="{{ $src }}" type="{{ $videoType }}">
            @foreach($srcSets as $src)
                <source src="{{ $src['src'] }}" type="{{ $src['type'] ?? '' }}">
            @endforeach
            <p class="vjs-no-js">
                {{ __('Please enable JavaScript to play this video.') }}
            </p>
        </video>
@endif
