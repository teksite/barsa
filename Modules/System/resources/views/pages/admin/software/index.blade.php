<x-main::admin-layout>
    @section('title' , __(':title list',['title'=>__('software')]))
    @section('header-description' , __("in this window you can see all :title (:item)", ['title'=>__('solutions') ,'item'=>$solution->title]))

    @section('hero-start')
        <x-main::link-header :title="__(':title list',['title' =>__('solutions')])" :href="route('admin.solutions.index')"/>
        <x-main::link-header :title="__('edit :title',['title' =>__('solution')])" :href="route('admin.solutions.edit', $solution)"/>
        <x-main::link-header :title="__('new :title',['title' =>__('software')])" :href="route('admin.solutions.software.create' , $solution)"/>

        @can('software-delete')
            {{--<x-main::link-trash :route="route('admin.solutions.trash.index')" count="{{$trashCount}}"/>--}}
        @endcan

    @endsection

    @section('hero-end')
        <x-main::link-header :title="__(':title list',['title' =>__('groups')])" :href="route('admin.solutions.groups.index' , $solution)"/>

        <x-main::search/>
    @endsection

    <x-main::box>
        <x-main::table :header="['id'=>'#',__('featured image'),'title'=>__('title'), 'group_id'=>__('group'),]">
            @if($software->count())
                @foreach($software as $sftware)
                    <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                        <td class="p-3">{{$software->firstItem() + $loop->index}}</td>
                        <td class="p-3">
                            <img width="50" src="{{$sftware->featured_image}}"
                                 alt="{{__('featured image')}} {{$sftware->title}}" loading="lazy" decoding="async"
                                 fetchPriority="low">
                        </td>
                        <td class="p-3">{{$sftware->title}}</td>
                        <td class="p-3">{{$sftware->group?->title ?? '-'}}</td>
                        <td class="p-3">
                            <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                <x-main::link-show :route="route('admin.solutions.software.show' , [$solution ,$sftware])" title="{{$sftware->title}}"/>

                                @can('software-edit')
                                    <x-main::link-edit :route="route('admin.solutions.software.edit' , [$solution ,$sftware])" title="{{$sftware->title}}"/>
                                @endcan
                                @can('software-delete')
                                    <x-main::link-delete :route="route('admin.solutions.software.destroy' , [$solution ,$sftware])" title="{{$sftware->title}}"/>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="8" class="p-3">
                        <p class="text-center">
                            {{__('no item has been found')}}
                        </p>
                    </td>
                </tr>
            @endif
            @if($software?->links())
                <x-slot:foot>
                    <tr>
                        <td colspan="8" class="p-3">
                            {{$software->appends($_GET)->links()}}
                        </td>
                    </tr>
                </x-slot:foot>
            @endif
        </x-main::table>
    </x-main::box>
</x-main::admin-layout>
