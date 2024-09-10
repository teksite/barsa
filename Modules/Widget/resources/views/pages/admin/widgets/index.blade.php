<x-main::admin-layout>
    @section('title' , __(':title list',['title' =>__('widgets')]))
    @section('header-description' , __("in this window you can see all :title", ['title'=>__('widgets')]))

    @section('hero-start')
        @can('widget-create')
            <x-main::link-header :title="__('new :title',['title'=>__('widget')])" :href="route('admin.widgets.create')"/>

        @endcan
        @can('widget-delete')
            <x-main::link-trash :route="route('admin.widgets.trash.index')" count="{{$trashCount}}"/>
        @endcan
    @endsection

    @section('hero-end')
        <x-main::search/>
    @endsection

    @if($widgets->count())
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4 xl:grid-cols-6">
            @foreach($widgets as $widget)
                <x-main::box class="group h-full flex flex-col gap-3 justify-between items-center">
                    <span class="p font-bold">
                        {{$widget->title}}
                    </span>
                    <span class="text-gray-600 text-xs">
                       <span class="select-none">label: </span>{{$widget->label}}
                    </span>
                    <div class="flex items-center gap-3 justify-center invisible group-hover:visible">
                        @can('widget-edit')
                            <x-main::link-edit :route="route('admin.widgets.edit' , $widget)" title="{{$widget->name}}"/>
                        @endcan

                        @can('widget-delete')
                            <x-main::link-delete :route="route('admin.widgets.destroy' , $widget)" title="{{$widget->name}}"/>
                        @endcan
                    </div>

                </x-main::box>
            @endforeach
        </div>

    @else
        <div class="p-3">
            <p class="text-center">
                {{__('no item has been found')}}
            </p>
        </div>
    @endif
    @if($widgets->links())

        <div class="p-3">
            {{$widgets->appends($_GET)->links()}}
        </div>
    @endif
</x-main::admin-layout>
