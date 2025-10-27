@props(['video' => null, 'poster' => null, 'type' => 'mp4', 'srcSets' => [], 'checkUrl' => null ,'videoId'=>null])

@php
    $videoType = match ($type) {
        'mp4' => 'video/mp4',
        'm3u8' => 'application/x-mpegURL',
        default => 'video/mp4'
    };


@endphp

@if($video)
    <div class="video-container">
        <video
            data-resolver="{{$videoId}}"
            class="video-js w-full h-auto aspect-video"
            poster="{{ $poster }}"
            data-type="{{ $type }}"
            {{ $checkUrl ? 'data-check-url='.$checkUrl : '' }}
            data-token="{{csrf_token()}}"
            controls
        >
            <source src="{{ $video }}" type="{{ $videoType }}">
            @foreach($srcSets as $src)
                <source src="{{ $src['src'] }}" type="{{ $src['type'] ?? '' }}">
            @endforeach
            <p class="vjs-no-js">
                {{ __('Please enable JavaScript to play this video.') }}
            </p>
        </video>
    </div>
@endif
