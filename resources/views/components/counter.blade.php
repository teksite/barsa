@props(['title' ,'prefix'=>'+', 'start'=>0 , 'end'=>100 , 'speed'=>1000 ])
<div
    {{$attributes->merge(['class'=>'counterNumber '])}}
    data-count-start="{{$start}}"
    data-count-end="{{$end}}"
    data-count-speed="{{$speed}}">
    <span class="text-bold text-center">
     {{$title}}
     </span>
    <span dir="ltr">{{$prefix}}
        <span class="count text-5xl">
            {{$end}}
        </span>
    </span>
</div>
