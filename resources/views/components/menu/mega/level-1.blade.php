@props(['items'])
@php
    $cols = match(true) {
        $items->count()  >3  => 'grid-cols-3',
        $items->count() == 3 => 'grid-cols-3',
        $items->count() == 2 => 'grid-cols-2',
        default => 'grid-cols-1',
    };
@endphp
@if($items->count())
    <ul class="grid {{$cols}} gap-6 xl:gap-9 px-3 mx-auto">
        @foreach($items->sortBy('position') as $index=>$item)
            <li class="{{$item->children()->count() ? 'group' :''}} {{$item->classes}}">
                <a {{$item->url ? "href=$item->url" :''}} class="relative flex justify-between w-full select-none group items-center rounded px-2 py-2 {{$item->url ? 'hover:bg-zinc-100' : 'text-gray-400'}}">
                    @if($item->pre_icon)
                        <i class="inline-block tkicon fill-none stroke-sky-600" data-icon="{{$item->pre_icon}}"></i>
                    @endif
                        @if($item->image)
                            <figure class="flex items-center gap-3 flex-col justify-center">
                                <img src="{{$item->image}}" alt="{{$item->title}}" width="300" height="200"
                                     class="w-full h-auto">
                                <figcaption class=""> {{ $item->title }}</figcaption>
                            </figure>
                        @else
                            <span class="text-start">
                                {{ $item->title }}
                            </span>
                        @endif
                    @if($item->next_icon)
                        <i class="inline-block tkicon fill-none stroke-sky-600" data-icon="{{$item->next_icon}}"></i>
                    @endif
                </a>
                @if($item->subtitle)
                    <span class="subtitle text-sm p">{!! $item->subtitle !!}</span>
                @endif

                <x-menu.mega.level-2 :items="$item->children"/>
            </li>
        @endforeach
    </ul>
@endif
