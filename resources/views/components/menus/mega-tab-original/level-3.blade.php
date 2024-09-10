@props(['items'])
@if($items->count())
    <ul class="space-y-3">
        @foreach($items as $item)
            <li>
                <a {{$item->url ? "href=$item->url" :''}}
                   class="relative flex justify-between w-full select-none group items-center rounded px-2 py-1.5 hover:bg-neutral-100 hover:text-neutral-900">
                    @if($item->pre_icon)
                        <i class="inline-block ttkicon fill-none stroke-gray-900 {{$item->pre_icon}}"></i>
                    @endif
                    {!! $item->title !!}
                    @if($item->next_icon)
                        <i class="inline-block tkicon fill-none stroke-gray-900 {{$item->next_icon}}"></i>
                    @endif
                </a>
            </li>
        @endforeach
    </ul>
@endif
