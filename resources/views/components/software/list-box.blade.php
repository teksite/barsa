@props(['items'=>[] ,'dark'=>true])
@if(count($items))
    <div x-data="{open:false}">
        <ul class="grid gap-12 md:grid-cols-2 xl:grid-cols-3 items-stretch" id="advantages-list" role="list">
            @foreach($items as $item)
                @if($item['title'] && $item['content'])
                    <li x-data="{item:{{$loop->index}}}"
                        class="advantages-item transition-all duration-300 ease-linear"
                        :class="{'hidden' : item > 5 && !open}"
                        role="listitem">
                        <x-box class="p-6 h-full flex flex-col justify-between gap-3" :dark="$dark">
                            <div>
                                <h3 class="{{$dark ? 'text-zinc-50' : ''}}">
                                    {{$item['title']}}
                                </h3>
                                <hr class="my-3 {{$dark ? 'border-zinc-600' : ''}}">
                                <div class="text-sm {{$dark ? 'text-zinc-100' : ''}}">
                                    {!! $item['content'] !!}
                                </div>
                            </div>
                            @isset($item['image'])
                                <img src="{{$item['image']}}" width="500" height="120"
                                     alt="{{$item['title']}}" loading="lazy" decoding="async"
                                     fetchpriority="low"
                                     class="w-full h-auto rounded-xl bordering">
                            @endisset
                        </x-box>
                    </li>
                @endif
            @endforeach
        </ul>
        @if(isset($items) && count($items) > 6)
            <div class="text-center mt-12">
                <x-button.outline type="button" role="button" id="reveal-advantages-list"
                                  aria-controls="advantages-list" @click="open=!open ; document.querySelector('#reveal-advantages-list').remove()"
                                  x-bind:class="open ? 'hidden' : ''"
                                  size="md" color="{{$dark ? 'white' :'blue'}}">
                    {{__('more items')}}
                </x-button.outline>
            </div>
        @endif
    </div>
@endif
