@props(['template'=>null ,'groups'=>[]])
@if(count($groups))
    @if($template ==='accordion')
        <div class="inner-container space-y-6 p-6 bordering">
            <h3 class="-mt-9 ">
                        <span class="inline-block bg-zinc-50 bordering px-3 py-2 rounded-lg">
                            {!! __('softwares') !!}
                        </span>
            </h3>
            @foreach($groups as $group=>$softwareList)
                <x-box class="px-6">
                    <x-accordion.single :title="$group">
                        @isset($softwareList['description'] )
                            <div class="my-6">
                                {!! $softwareList['description'] !!}
                            </div>
                        @endisset
                        <ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-3 items-center mt-3">
                            @foreach($softwareList['software'] as $software)
                                @php($parent=$loop->parent->index)
                                <li class="">
                                    <div
                                        class="p-3 rounded text-center bg-gradient-to-tr to-gray-900 {{$parent==0 ? 'from-blue-950 ':''}} {{$parent==1 ? 'from-red-950 ':''}} {{$parent==2 ? 'from-green-950 ':''}} {{$parent==3 ? 'from-yellow-950 ':''}} {{$parent==4 ? 'from-blue-950 ':''}} {{$parent==5 ? 'from-red-950 ':''}} {{$parent==6 ? 'from-green-950 ':''}}">
                                        <div class="border border-main_color rounded-lg p-3 bg-theme-1">
                                            <figure class="text-center p-3">
                                                <img src="{{$software->icon}}" width="80" height="80"
                                                     loading="lazy" fetchpriority="low" decoding="async"
                                                     alt="{{$software->title}}" class="mx-auto mb-3">
                                                <figcaption class="text-lg font-bold text-zinc-100">
                                                    <a href="{{$software->path()}}"
                                                       title="{{__('visit :title' ,['title'=>$software->title])}}">
                                                        {{$software->title}}
                                                    </a>
                                                </figcaption>
                                            </figure>
                                            @if($software->excerpt)
                                                <p class="block text-center text-zinc-200 text-sm">
                                                    {{$software->excerpt}}
                                                </p>
                                            @endif
                                            <a href="{{$software->path()}}"
                                               class="inline-block mt-6 bg-yellow-400 hover:bg-yellow-600 px-3 py-1 rounded-lg text-primary-950"
                                               title="{{__('visit :title' ,['title'=>$software->title])}}">
                                                {{__('visit')}}
                                            </a>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </x-accordion.single>
                </x-box>
            @endforeach
        </div>
    @else
        @foreach($groups as $group=>$softwareList)
            <div class="inner-container p-6 softwareListBox rounded-lg bordering mb-12 shadow-lg x-box">
                <ul class="space-y-6">
                    <li>
                        <div class="">
                            <h3 class="-mt-9 ">
                                        <span class="inline-block bg-white bordering px-3 py-2 rounded-lg">
                                            {!! __($group) !!}
                                        </span>
                            </h3>
                            @isset($softwareList['description'])
                                <p>
                                    {!! $softwareList['description'] !!}
                                </p>
                            @endisset
                        </div>
                        <ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-3 items-center mt-3">
                            @foreach($softwareList['software'] as $software)
                                @php($parent=$loop->parent->index)
                                <li class="">
                                    <div
                                        class="p-3 rounded text-center bg-gradient-to-tr to-gray-900 {{$parent==0 ? 'from-blue-950 ':''}} {{$parent==1 ? 'from-red-950 ':''}} {{$parent==2 ? 'from-green-950 ':''}} {{$parent==3 ? 'from-yellow-950 ':''}} {{$parent==4 ? 'from-blue-950 ':''}} {{$parent==5 ? 'from-red-950 ':''}} {{$parent==6 ? 'from-green-950 ':''}}">
                                        <div class="border border-main_color rounded-lg p-3 bg-theme-1">
                                            <figure class="text-center p-3">
                                                <img src="{{$software->icon}}" width="80" height="80"
                                                     loading="lazy" fetchpriority="low" decoding="async"
                                                     alt="{{$software->title}}" class="mx-auto mb-3">
                                                <figcaption class="text-lg font-bold text-zinc-100">
                                                    <a href="{{$software->path()}}"
                                                       title="{{__('visit :title' ,['title'=>$software->title])}}">
                                                        {{$software->title}}
                                                    </a>
                                                </figcaption>
                                            </figure>
                                            @if($software->excerpt)
                                                <p class="block text-center text-zinc-200 text-sm">
                                                    {{$software->excerpt}}
                                                </p>
                                            @endif
                                            <a href="{{$software->path()}}"
                                               class="inline-block mt-6 bg-yellow-400 hover:bg-yellow-600 px-3 py-1 rounded-lg text-primary-950"
                                               title="{{__('visit :title' ,['title'=>$software->title])}}">
                                                {{__('visit')}}
                                            </a>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                </ul>
            </div>
        @endforeach
    @endif
@endif
