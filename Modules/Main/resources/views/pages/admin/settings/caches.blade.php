<x-main::admin-layout>
    @section('title' , __('edit :title',['title'=>__('site caches')]))
    @section('header-description' , __("in this window you can see all :title", ['title'=>__('caches')]))

    @php($types=['cache','view','config','route','event','optimize'])

    <section class="mb-6 grid md:grid-cols-2 gap-6">
    <div>
        @foreach($types as $type)
            <x-main::box class="flex items-center justify-between mb-6">
                <div class="px-3 py-1">
                    <h2 class="mb-3">{{__($type)}}</h2>
                    <p class="text-sm">
                        {{__('handling the caches :title',['title'=>__($type)])}}
                    </p>
                </div>
                <div class="flex items-center justify-end">
                    <div class="px-3 py-1">
                        @if(!in_array($type ,['cache' , 'optimize']))
                            <form method="POST" action="{{route('admin.settings.caches.save' ,['type'=>$type])}}">
                                @csrf
                                <button type="submit" role="button" title="{{__('save')}}">
                                    <i class="tkicon floppy stroke-blue-600 fill-none" size="16"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                    <div class="px-3 py-1">
                        <form method="POST" action="{{route('admin.settings.caches.destroy' ,['type'=>$type])}}">
                            @csrf @method('DELETE')
                            <button type="submit" role="button" title="{{__('destroy')}}">
                                <i class="tkicon trash stroke-red-600 fill-none" size="16"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </x-main::box>
        @endforeach
    </div>
        <div>
            <x-main::box class="flex items-center justify-between mb-6">
                <div class="px-3 py-1">
                    <h2 class="mb-3">{{__('caching responses')}}</h2>
                    <p class="text-sm">
                        {{__('handling the caches :title',['title'=>__('responses')])}}
                    </p>
                </div>
                <div class="flex items-center justify-end">
                    <div class="px-3 py-1">
                    <div class="px-3 py-1">
                        <form method="POST" action="{{route('admin.settings.caches.destroy' ,['type'=>'response'])}}">
                            @csrf @method('DELETE')
                            <button type="submit" role="button" title="{{__('destroy')}}">
                                <i class="tkicon trash stroke-red-600 fill-none" size="16"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </x-main::box>
        </div>
    </section>

</x-main::admin-layout>
