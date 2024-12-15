<x-main::admin-list-layout>
    @section('title' , __(':title list',['title'=>__('users')]))
    @section('header-description' , __("in this window you can see all :title", ['title'=>__('users')]))

    @section('hero-start-section')
        @can('user-create')
            <x-main::link.header :title="__(':title list',['title'=>__('users')])" :href="route('admin.academy.users.index')"/>
            <x-main::link.header :title="__(':title list',['title'=>__('roles')])" :href="route('admin.academy.roles.index')"/>
        @endcan
    @endsection
    @section('hero-end-section')
        <x-main::search/>
    @endsection

    @section('main')
        <x-main::box>
            <x-main::table :header="['id'=>'#','title'=>'title','email'=>'email','phone'=>'phone','role',]">
                @if($users->count())
                    @foreach($users as $key=>$user)
                        <tr class="group hover:bg-slate-100">
                            <td class="p-3">{{$users->firstItem() + $key}}</td>
                            <td class="p-3">{{$user->name}}</td>
                            <td class="p-3">{{$user->email}}</td>
                            <td class="p-3">{{$user->phone}}</td>
                            <td class="p-3 text-xs">{{$user->roles->pluck('title')->implode(',')}}</td>
                            <td class="p-3">
                                <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                    @can('course-user-edit')
                                        <x-main::link.sub :route="route('admin.academy.users.edit' , $user)" title="{{$user->name}}"/>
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
                @if($users?->links())
                    <x-slot:foot>
                        <tr>
                            <td colspan="4" class="p-3">
                                {{$users->appends($_GET)->links()}}
                            </td>
                        </tr>
                    </x-slot:foot>
                @endif
            </x-main::table>
        </x-main::box>
    @endsection

</x-main::admin-list-layout>

