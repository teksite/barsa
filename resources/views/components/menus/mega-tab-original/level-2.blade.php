@props(['items'])
@if($items->count())
    <div class="h-full">
    @foreach($items as $item)
        @if($item->children->count())
            <ul x-show="menu === {{$loop->index}}" class="grid  gap-6 xl:gap-12 @if($item->children->count() < 2) grid-cols-2  @else grid-cols-3  @endif">
                @foreach($item->children as $itm)
                    <li>
                        <a {{$itm->url ? "href=$itm->url" :''}}
                           class="w-full select-none group items-center rounded px-2 py-1.5 hover:bg-neutral-100 hover:text-neutral-900 ">
                            <span class="">
                                @if($itm->pre_icon)
                                    <i class="inline-block tkicon fill-none stroke-gray-900 {{$itm->pre_icon}}"></i>
                                @endif
                                {!! $itm->title !!}
                                @if($itm->next_icon)
                                    <i class="inline-block tkicon fill-none stroke-gray-900 {{$itm->next_icon}}"></i>
                                @endif
                            </span>
                            @if($itm->subtitle)
                                <span class="subtitle text-xs p">{!! $itm->subtitle !!}</span>
                            @endif
                        </a>

                        @if($itm->children->count() )
                            <hr class="my-1">
                            <x-menus.mega-tab.level-3 :items="$itm->children"/>
                        @endif
                    </li>

                @endforeach
{{--                    <li class="self-end">--}}
{{--                       <x-client.link-hollow href="/demo-request" text="درخواست دمو"/>--}}
{{--                    </li>--}}
            </ul>
        @endif

    @endforeach
    </div>
@endif
