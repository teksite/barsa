<x-main::admin-layout>
    @section('title' , __(':title list',['title'=>__('roles')]))
    @section('header-description' , __("in this window you can see all :title", ['title'=>__('roles')]))

    @section('hero-start')
        <x-main::link-header :title="__(':title list',['title'=>__('users')])" :href="route('admin.courses.users.index')"/>
        <x-main::link-header :title="__(':title list',['title'=>__('roles')])" :href="route('admin.courses.roles.index')"/>
    @endsection
    @section('hero-end')
        <x-main::search/>
    @endsection

    <x-main::box>
        <x-main::table :header="['id'=>'#','title'=>'title','description'=>'description',]">
            @if($roles->count())
                @foreach($roles as $key=>$role)
                    <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                        <td class="p-3">{{$roles->firstItem() + $key}}</td>
                        <td class="p-3">{{$role->title}}</td>
                        <td class="p-3">{{$role->description}}</td>
                        <td class="p-3">
                            <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                @can('course-user-edit')
                                    <x-main::link-sub :route="route('admin.courses.roles.edit' , $role)" :title="__('courses')"/>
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
            @if($roles?->links())
                <x-slot:foot>
                    <tr>
                        <td colspan="4" class="p-3">
                            {{$roles->appends($_GET)->links()}}
                        </td>
                    </tr>
                </x-slot:foot>
            @endif
        </x-main::table>
    </x-main::box>
</x-main::admin-layout>
