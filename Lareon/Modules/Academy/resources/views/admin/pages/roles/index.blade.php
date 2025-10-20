<x-lareon::admin-list-layout>
    @section('title', __(':title list',['title'=>__('roles')]))
    @section('description', __('in this section, you can manage roles access to courses'))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.academy.users.index')" :title="__('users')"/>
        <x-lareon::link.btn-outline :href="route('admin.academy.roles.index')" :title="__('roles')"/>
    @endsection
    @section('list')
        <x-lareon::box>
            <x-lareon::table :headers="['id'=>'#','title'=>__('title'),]">
                @if(count($roles))
                @foreach($roles as $key=>$role)
                    <tr>
                        <td class="p-3">{{$roles->firstItem() + $key}}</td>
                        <td>{{$role->title}}</td>
                        <td>
                            <div class="action">
                                <x-lareon::link.edit :href="route('admin.academy.roles.edit' , $role)" can="admin.course.access.edit"/>
                            </div>
                        </td>
                    </tr>
                @endforeach
                @else
                    <tr>
                        <td colspan="6">
                            <p class="text-center">
                                {{__('no item has been found')}}.
                            </p>
                        </td>
                    </tr>
                @endif
            </x-lareon::table>
            {{$roles->appends($_GET)->links()}}
        </x-lareon::box>
    @endsection

</x-lareon::admin-list-layout>
