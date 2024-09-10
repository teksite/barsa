<x-main::admin-layout>
    @section('title' , __(':title list',['title' =>__('announcements')]))
    @section('header-description' , __("in this window you can see all :title", ['title'=>__('announcements')]))

    @section('hero-start')
        @can('announcement-create')
            <x-main::link-header :title="__('new :title',['title'=>__('announcement')])" :href="route('admin.announcements.create')"/>
        @endcan
            @can('announcement-delete')
{{--                <x-main::link-trash :route="route('admin.announcements.trash.index')" count="{{$trashCount}}"/>--}}
            @endcan
    @endsection
    @section('hero-end')
        <x-main::search/>
    @endsection

    <x-main::box>
        <x-main::table :header="['#',__('title'),__('message'),__('pinned'),]">
            @if($announcements->count())
                @foreach($announcements as $announcement)
                    <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                        <td class="p-3">{{$announcements->firstItem() + $loop->index}}</td>
                        <td class="p-3 min-w-fit">{{$announcement->title}}</td>
                        <td class="p-3 text-sm">
                            <p class="line-clamp-1">
                                {{$announcement->message}}
                            </p>
                        </td>
                        <td class="p-3 font-bold text-xs">{{$announcement->pinned ? __('pinned') : ''}}</td>
                        <td class="p-3">
                            <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                @can('announcement-delete')
                                <x-main::link-delete :route="route('admin.announcements.destroy' , $announcement)" title="{{$announcement->name}}"/>
                                @endcan
                                <x-main::link-show :route="route('admin.announcements.show' , $announcement)" title="{{$announcement->name}}"/>
                            </div>
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="6" class="p-3">
                        <p class="text-center">
                            {{__('no item has been found')}}
                        </p>
                    </td>
                </tr>
            @endif
            @if($announcements?->links())
                <x-slot:foot>
                    <tr>
                        <td colspan="6" class="p-3">
                            {{$announcements->appends($_GET)->links()}}
                        </td>
                    </tr>
                </x-slot:foot>
            @endif
        </x-main::table>
    </x-main::box>
</x-main::admin-layout>
