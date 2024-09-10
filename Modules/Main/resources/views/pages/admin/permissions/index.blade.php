<x-main::admin-layout>
    @section('title' , __(':title list',['title'=>__('permissions')]))
    @section('header-description' , __("in this window you can see all :title", ['title'=>__('permissions')]))

    @section('hero-start')
        @can('permission-create')
            <x-main::link-header :title="__('new :title',['title' =>__('permission')])" :href="route('admin.permissions.create')"/>
        @endcan
    @endsection
    @section('hero-end')
        <x-main::search/>
    @endsection

    <x-main::box>
        <x-main::table :header="['id'=>'#','title'=>'title','description'=>'description',]">
            @if($permissions)
                @foreach($permissions as $permission)
                    <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                        <td class="p-3">{{$permissions->firstItem() + $loop->index}}</td>
                        <td class="p-3">{{$permission->title}}</td>
                        <td class="p-3">{{$permission->description}}</td>
                        <td class="p-3">
                            <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                @can('permission-edit')
                                <x-main::link-edit :route="route('admin.permissions.edit' , $permission)" title="{{$permission->name}}"/>
                                @endcan

                                @can('permission-delete')
                                <x-main::link-delete :route="route('admin.permissions.destroy' , $permission)" title="{{$permission->name}}"/>
                                @endcan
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
            @if($permissions?->links())
                <x-slot:foot>
                    <tr>
                        <td colspan="4" class="p-3">
                            {{$permissions->appends($_GET)->links()}}
                        </td>
                    </tr>
                </x-slot:foot>
            @endif
        </x-main::table>
    </x-main::box>
</x-main::admin-layout>
