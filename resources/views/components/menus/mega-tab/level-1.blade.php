@props(['items'])
@if($items->count())
    <ul class="border-e border-slate-200 divide-y divide-slate-200 ">
        @foreach($items as $item)
            <li class="flex justify-start ">
                <div class="p-3 w-full hover:bg-neutral-100  dark:hover:bg-slate-900 hover:text-neutral-900 dark:hover:text-slate-200" :class="{'bg-neutral-100 dark:bg-slate-900' : menu == {{$loop->index}}}">
                    <a {{$item->url ? "href=$item->url" :''}}
                       class="relative flex justify-start w-full select-none group items-center rounded p-3" :class="menu =={{$loop->index}} ? '111' : '222'"
                       @click.prevent="menu ={{$loop->index}}">
                        @if($item->pre_icon)
                            <i class="inline-block tkicon fill-none stroke-sky-600 {{$item->pre_icon}}"></i>
                        @endif
                        {!! $item->title !!}
                        @if($item->next_icon)
                            <i class="inline-block tkicon fill-none stroke-sky-600 {{$item->next_icon}}"></i>
                        @endif
                    </a>
                </div>
            </li>
        @endforeach
    </ul>
@endif
