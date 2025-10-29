@props(['items'=>[]])
@if(count($items))
    <ul {{$attributes->merge(['class'=>'absolute z-10  min-w-xs bg-zinc-50 rounded-lg px-3 py-3 space-y-6 invisible mt-3 border border-zinc-200 shadow-lg'])}}>
        @foreach($items as $item)
            <li class="relative group">
                <x-menu.item :item="$item" active="{{request()->url() === url($item->url) ? '1' : ''}}"/>
                <x-menu.simple.sub id="item__{{$item->id}}" aria-labelledby="item__{{$item->id}}" :items="$item->children"/>
            </li>
        @endforeach
    </ul>
@endif
