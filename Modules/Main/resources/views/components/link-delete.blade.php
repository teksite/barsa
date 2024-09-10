@props(['route' ,'title'=>null])
@php($randomId='instance-'.rand(123,987).'-form')
<form method="POST"  id="{{$randomId}}" action="{{$route}}">
    @csrf  @method('DELETE')
</form>
<a href="{{$route}}" class="flex items-center justify-center gap-1 delete-item-btn" title="{{__('delete')}} {{$title}}" target="{{$randomId}}">
    <i class="tkicon trash stroke-red-600 fill-none" ></i>
</a>


