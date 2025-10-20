<x-lareon::admin-list-layout>
    @section('title', __(':title list',['title'=>__('users')]))
    @section('description', __('in this section, you can grant users access to courses and enable downloads'))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.academy.users.index')" :title="__('users')"/>
        <x-lareon::link.btn-outline :href="route('admin.academy.roles.index')" :title="__('roles')"/>
    @endsection
    @section('list')
        <x-lareon::box>
            <x-lareon::table :headers="['id'=>'#',__('featured image') ,'name'=>__('name'),'phone'=>__('phone'),'email'=>__('email'),]">
                @if(count($users))
                @foreach($users as $key=>$user)
                    <tr>
                        <td class="p-3">{{$users->firstItem() + $key}}</td>
                        <td><img src="/storage/admin/avatar-default.jpg" alt="{{$user->name}}" width="45" height="45" fetchpriority="low" decoding="async" loading="lazy"></td>
                        <td>{{$user->name}}</td>
                        <td>{{$user->phone}}</td>
                        <td>{{$user->email}}</td>
                        <td>
                            <div class="action">
                                <x-lareon::link.edit :href="route('admin.academy.users.edit' , $user)" can="admin.course.access.edit"/>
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
            {{$users->appends($_GET)->links()}}
        </x-lareon::box>
    @endsection

</x-lareon::admin-list-layout>
