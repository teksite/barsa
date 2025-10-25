@props(['items'=>[] ,'label'=>null])
<ul class="flex items-center gap-6 text-zinc-900 menu-main" id="{{$label ?? random_int(10,100)}}">
    @foreach($items as $item)
        <li class="" x-data="{ dropdownOpen: false }" aria-controls="item__{{$item->id}}" :aria-expanded="dropdownOpen" @click.away="dropdownOpen=false">
            <x-menu.item :item="$item" active="{{request()->url() === url($item->url) ? '1' : ''}}"/>
            @if(str_contains($item->classes , 'mega-menu-col'))
                <x-menu.mega-tab.load :items="$item->children" x-bind:class="dropdownOpen ? 'visible' : 'invisible'" id="item__{{$item->id}}" aria-labelledby="item__{{$item->id}}" :id="$item->id"/>
            @elseif(str_contains($item->classes , 'mega-menu'))
                <x-menu.mega.load :items="$item->children" x-bind:class="dropdownOpen ? 'visible' : 'invisible'" id="item__{{$item->id}}" aria-labelledby="item__{{$item->id}}" :id="$item->id"/>
            @else
            <x-menu.simple.load :items="$item->children"  x-bind:class="dropdownOpen ? 'visible' : 'invisible'" id="item__{{$item->id}}" aria-labelledby="item__{{$item->id}}"/>
            @endif
        </li>
    @endforeach
</ul>
