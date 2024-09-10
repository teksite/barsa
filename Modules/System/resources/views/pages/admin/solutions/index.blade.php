<x-main::admin-layout>
    @section('title' , __(':title list',['title'=>__('solutions')]))
    @section('header-description' , __("in this window you can see all :title", ['title'=>__('solutions')]))

    @section('hero-start')
        @can('software-create')
            <x-main::link-header :title="__('new :title',['title'=>__('solution')])" :href="route('admin.solutions.create')"/>
        @endcan
        @can('software-delete')
{{--            <x-main::link-trash :route="route('admin.solutions.trash.index')" count="{{$trashCount}}"/>--}}
        @endcan

    @endsection

    @section('hero-end')
        <x-main::search/>
    @endsection

    <x-main::box>
        <x-main::table :header="['#',__('featured image'),__('title'),]">
            @if($solutions->count())
                @foreach($solutions as $solution)
                    <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                        <td class="p-3">{{$solutions->firstItem() + $loop->index}}</td>
                        <td class="p-3">
                            <img width="50" src="{{$solution->featured_image}}"
                                 alt="{{__('featured image')}} {{$solution->title}}" loading="lazy" decoding="async"
                                 fetchPriority="low">
                        </td>
                        <td class="p-3">{{$solution->title}}</td>
                        <td class="p-3">
                            <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                <x-main::link-show :route="route('admin.solutions.show' , $solution)" title="{{$solution->title}}"/>
                                <x-main::link-sub :route="route('admin.solutions.groups.index' , $solution)" title="{{__('groups')}}"/>
                                <x-main::link-sub :route="route('admin.solutions.software.index' , $solution)" title="{{__('software')}}"/>

                                @can('software-edit')
                                    <x-main::link-edit :route="route('admin.solutions.edit' , $solution)" title="{{$solution->title}}"/>
                                @endcan
                                @can('software-delete')
                                    <x-main::link-delete :route="route('admin.solutions.destroy' , $solution)" title="{{$solution->title}}"/>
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
            @if($solutions?->links())
                <x-slot:foot>
                    <tr>
                        <td colspan="8" class="p-3">
                            {{$solutions->appends($_GET)->links()}}
                        </td>
                    </tr>
                </x-slot:foot>
            @endif
        </x-main::table>
    </x-main::box>
</x-main::admin-layout>
