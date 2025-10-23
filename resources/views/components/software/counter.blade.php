@props(["iconSize"=>"32"])
@php
    $reasons=[
        ['title'=>'تجربه','start'=>'0','end'=>'10','speed'=>'4000','icon'=>'sparkles','prefix'=>'+','append'=>'سال'],
        ['title'=>'مشتری','start'=>'0','end'=>'100','speed'=>'1000','icon'=>'users','prefix'=>'+','append'=>''],
        ['title'=>'پروژه','start'=>'0','end'=>'1000','speed'=>'5000','icon'=>'briefcase','prefix'=>'+','append'=>''],
        ['title'=>'رضایت‌مندی','start'=>'0','end'=>'90','speed'=>'4000','icon'=>'thumb-up','prefix'=>'+','append'=>''],
]
@endphp
<div class="grid gap-1 grid-cols-2 md:grid-cols-4 justify-between px-6 lg:divide-x divide-zinc-600" dir="ltr">
    @foreach($reasons as $reason)
        <div class="flex flex-col items-center gap-3 p-3">
            <i class="tkicon fill-none stroke-primary-100" data-icon="{{$reason['icon']}}" size="{{$iconSize}}"></i>
            <span class="counterNumber text-xl p" data-count-start="{{$reason['start'] ?? 0}}" data-count-end="{{$reason['end'] ?? 100}}" data-count-speed="{{$reason['speed'] ?? 1000}}">
            <span dir="ltr">
                {{$reason['prefix'] ?? '+'}}
                <span class="count">
                    {{$reason['end'] ?? 100}}
                </span>
            </span>
            {{$reason['append']}}
           </span>
            <span class="text-sm p">
                {{$reason['title']}}
           </span>
        </div>
    @endforeach
</div>
