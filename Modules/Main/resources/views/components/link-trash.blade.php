@props(['route' ,'count'=>0])

<a href="{{$route}}" class="flex items-center justify-center gap-1 text-orange-600" title="{{__('trash')}}">
    {{__('trashes')}}
    <span class="text-sm text-white p-0.5 rounded-full bg-orange-600">{{$count}}</span>
</a>


