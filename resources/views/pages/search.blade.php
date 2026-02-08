<x-client-layout :seo="$seo">
    {{--    <x-slot name="editAddressPage">{{route('admin.pages.edit',$page)}}</x-slot>--}}
    <header class="py-12">
        <div class="text-center mb-12">
            <div class="relative inline-block mx-auto w-fit">

                <h1 class="text-5xl text-center">
                    <span class="text-main_color">{{__('search')}}
                </h1>
                <p class="text-center mb-0 capitalize">
                    {{__('search in :site' ,['site'=>__(config('app.name'))])}}.
                </p>
            </div>
        </div>
    </header>
    <main class="py-12 inner-container">
        <search>
            <form action="{{route('search')}}" method="get">
                <div>
                    <x-input.label :title="__('search')" class="mb-3" for="searchInput"/>
                    <div class="flex items-stretch">
                        <x-input.text id="searchInput" name="q" class="w-full block" type="text"
                                      placehoder="{{__('search')}}..." :value="request()->q"/>
                        <x-button.outline class="w-fit min-w-fit" color="blue">{{__('search')}}</x-button.outline>
                    </div>
                </div>
            </form>
            <nav class="mt-6 flex items-center gap-6">
                <span class="font-semibold text-sm">{{__('based on')}}:</span>
                <ul class="flex items-center gap-2 flex-wrap ">
                    <li>
                        <a href="{{request()->fullUrlWithoutQuery(['label'])}}"
                           class="px-2 py-1 bordering rounded-lg text-sm hover:bg-green-300 {{request()->input('label' ) === null ? 'bg-green-200':''}}" >
                            {{__('all')}}
                        </a>
                    </li>
                    @foreach($result['count'] ?? [] as $model=>$count)
                        <li>
                            <a href="{{request()->fullUrlWithQuery(['s'=>request()->s,'label'=>$model])}}"
                               class="{{$count > 0 ? 'text-green-700' : ''}} px-2 py-1 bordering rounded-lg text-sm hover:bg-green-300 {{request()->input('label' ,'tag') === $model ? 'bg-green-200':''}}" >
                                {{__($model)}} ({{$count ?? 0}})
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </search>

        @if(request()->q)
            <hr class="border-zinc-600 my-6">
            @if(count($result['items'] ?? []))
                <ul class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 items-stretch gap-6">
                    @foreach($result['items'] as $item)
                        <li class="h-full">
                            <x-box class="flex flex-col gap-3 justify-between h-full">
                                <a class="text-center" href="{{$item->path()}}">
                                    @if($item->featured_image)
                                        <img src="{{$item->featured_image}}" alt="{{$item->title ?? $item->name}}"
                                             width="300" height="200" fetchpriority="low" decoding="async"
                                             loading="lazy">
                                    @endif
                                    <span class="text-sm font-semibold">
                                        {{$item->title ?? $item->name}}
                                    </span>
                                </a>


                            </x-box>
                        </li>
                    @endforeach
                </ul>
                <div class="my-6">
                    {{($result['items'])->appends($_GET)->links()}}
                </div>
            @else
                <p>
                    {{__('nothing has been found. try another word to search')}}.
                </p>
            @endif
        @endif

    </main>
</x-client-layout>
