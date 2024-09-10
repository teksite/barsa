<x-main::admin-layout>
    @section('title' , __(':title list',['title' =>__('users')]))
    @section('header-description' , __("in this window you can see all :title", ['title'=>__('users')]))

    @section('hero-start')
        @can('user-create')
            <x-main::link-header :title="__('new :title',['title' =>__('user')])" :href="route('admin.users.create')"/>
        @endcan
    @endsection
    @section('hero-end')
        <x-main::search/>
    @endsection

    <x-main::box>
        <x-main::table :header="['id'=>'#','name'=>'name','phone'=>'phone','email'=>'email','roles'=>'roles',]">
            @if($users->count())
                @foreach($users as $user)
                    <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                        <td class="p-3">{{$users->firstItem() + $loop->index}}</td>
                        <td class="p-3">{{$user->name}}</td>
                        <td class="p-3">{{$user->phone}}</td>
                        <td class="p-3">{{$user->email}}</td>
                        <td class="p-3">{{$user->roles->pluck('title')->implode(', ')}}</td>
                        <td class="p-3">
                            <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                @can('user-edit')
                                <x-main::link-edit :route="route('admin.users.edit' , $user)" title="{{$user->name}}"/>
                                @endcan
                                <x-main::link-show :route="route('admin.users.show' , $user)" title="{{$user->name}}"/>
                                @can('user-delete')
                                <x-main::link-delete :route="route('admin.users.destroy' , $user)" title="{{$user->name}}"/>
                                @endcan
                                    {!! \Nwidart\Modules\Facades\Module::getMenu('admin','user-index-links' , $user) !!}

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
                        <td colspan="6" class="p-3">
                            {{$users->appends($_GET)->links()}}
                        </td>
                    </tr>
                </x-slot:foot>
            @endif
        </x-main::table>
    </x-main::box>
</x-main::admin-layout>
