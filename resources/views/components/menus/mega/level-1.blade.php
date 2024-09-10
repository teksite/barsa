@props(['menu','items'])

@if($items->count())
    <ul class="grid @if($items->count() >= 3) grid-cols-3 @elseif($items->count() == 2) grid-cols-2 @else grid-cols-1 @endif gap-6 xl:gap-12 w-11/12 mx-auto">
        @foreach($items as $index=>$item)
            <li class="{{$item->children()->count() ? 'group' :''}} {{$item->classes}}">
                <a {{$item->url ? "href=$item->url" :''}} class="relative flex justify-between w-full select-none group items-center rounded px-2 py-1.5 {{$item->url ? 'hover:bg-neutral-100 ' : ''}} hover:text-neutral-900">
                    @if($item->pre_icon)
                        <i class="inline-block tkicon fill-none stroke-gray-900 {{$item->pre_icon}}"></i>
                    @endif
                        @if($item->image)
                            <figure class="flex items-center gap-3 flex-col justify-center">
                                <img src="{{$item->image}}" alt="{{$item->title}}" width="300" height="200"
                                     class="w-full h-auto">
                                <figcaption class="menu-btn"> {{ $item->title }}</figcaption>
                            </figure>
                        @else
                            {{ $item->title }}
                        @endif
                    @if($item->next_icon)
                        <i class="inline-block tkicon fill-none stroke-gray-900 {{$item->next_icon}}"></i>
                    @endif
                </a>
                @if($item->subtitle)
                    <span class="subtitle text-sm p">{!! $item->subtitle !!}</span>
                @endif

                <x-menus.mega.level-2 :items="$item->children"/>
            </li>
        @endforeach
    </ul>
@endif
