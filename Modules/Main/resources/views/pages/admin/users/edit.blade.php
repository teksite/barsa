<x-main::admin-editor-layout :instance="$user" method="PATCH">
    @section('title' , __('edit :title',['title'=>__('user')]))
    @section('header-description' , __("in this window you can edit the :title (:item)", ['title'=>__('user') , 'item'=>$user->name]))

    @section('formRoute',route('admin.users.update', $user))

    @section('hero-start-section')
        <x-main::link-header :title="__('all :title',['title' =>__('users')])" :href="route('admin.users.index')"/>

        @can('user-create')
            <x-main::link-header :title="__('new :title',['title' =>__('user')])" :href="route('admin.users.create')"/>
        @endcan
    @endsection
    @section('hero-end-section')
        @can('user-delete')
            <x-main::link-delete :route="route('admin.users.destroy' , $user)" title="{{$user->name}}"/>
        @endcan
    @endsection

    @section('main')
        <section class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            <x-main::box class="xl:col-span-2">
                <div class="my-3">
                    <x-main::input-label for="name" value="{{__('full name')}}/{{__('company name')}}"/>
                    <x-main::input-text id="name" class="block mt-1 w-full" type="text" name="name"
                                        :value="old('name') ?? $user->name"/>
                    <x-main::input-error :messages="$errors->get('name')" class="mt-2"/>
                </div>
                <div class="my-3">
                    <x-main::input-label for="email" value="{{__('email')}}"/>
                    <x-main::input-text id="email" class="block mt-1 w-full" type="email" name="email"
                                        :value="old('email') ?? $user->email"/>
                    <x-main::input-error :messages="$errors->get('email')" class="mt-2"/>
                </div>
                <div class="my-3">
                    <x-main::input-label for="phone" value="{{__('phone number')}}"/>
                    <x-main::input-text id="phone" class="block mt-1 w-full" type="tel" name="phone"
                                        :value="old('phone') ?? $user->phone"/>
                    <x-main::input-error :messages="$errors->get('phone')" class="mt-2"/>
                </div>
                <div class="my-3">
                    <x-main::input-label for="password" value="{{__('password')}}"/>
                    <x-main::input-text id="password" class="block mt-1 w-full" type="password" name="password"
                                        placeholder="{{__('leave it empty to not change')}}"/>
                    <x-main::input-error :messages="$errors->get('password')" class="mt-2"/>
                </div>
                <div class="my-3">
                    <x-main::input-label for="username" value="{{__('username')}}"/>
                    <x-main::input-text id="username" class="block mt-1 w-full" type="text"
                                        :value="$user->username" :readonly="true" :disabled="true"/>
                </div>
            </x-main::box>
            <div class="mb-3">
                @include('main::layouts.admin.sections.image' ,['open'=>'true' ,'name'=>'avatar', 'column'=>'avatar','title'=>'avatar','instance'=>$user ,'placeholder'=>'profile'])
            </div>
        </section>

        <section class="mb-6">
            <x-main::box>
                <h3>
                    {{__('extra information')}}
                </h3>
                <div class="grid gap-6 md:grid-cols-2 mb-6">
                    <x-main::input-error :messages="$errors->get('meta')" class="mt-2"/>
                    @php($meta= $user->getMeta('extra_info') ? json_decode($user->getMeta('extra_info')->value , true) : collect([]))
                    @foreach(array_column(\Modules\Main\Enums\UserMetaDataItems::cases(), 'name')  as $item)
                        @php($random='extra-'.rand(1000,9999))
                        <div class="">
                            <div class="flex items-center gap-3">
                                <x-main::input-checkbox name="meta[{{$item}}][status]"
                                                        :checked="old('meta.'.$item.'.status') || isset($meta[$item]['status'])"/>
                                <x-main::input-label for="{{$random}}" value="{{__($item)}}"/>
                            </div>
                            <x-main::input-text id="{{$random}}" class="block mt-1 w-full" type="text"
                                                name="meta[{{$item}}][value]"
                                                :value="old('meta.'.$item.'.value') ?? $meta[$item]['value'] ?? ''"/>

                            <x-main::input-error :messages="$errors->get('meta.'.$item.'.status')" class="mt-2"/>
                            <x-main::input-error :messages="$errors->get('meta.'.$item.'.value')" class="mt-2"/>
                            <x-main::input-error :messages="$errors->get('meta.'.$item)" class="mt-2"/>
                        </div>
                    @endforeach
                </div>
                <div class="mb-6">
                    <div class="flex items-center gap-3">
                        <x-main::input-checkbox name="meta[about][status]"
                                                :checked="old('meta.about.status') || isset($meta['about']['status'])"/>
                        <x-main::input-label for="about" value="{{__('about')}}"/>
                    </div>
                    <x-main::input-textarea rows="6" id="about" class="block mt-1 w-full" name="meta[about][value]"
                    >{{old('meta.about.value') ?? $meta['about']['value'] ?? ''}}</x-main::input-textarea>

                    <x-main::input-error :messages="$errors->get('meta.'.'about'.'.status')" class="mt-2"/>
                    <x-main::input-error :messages="$errors->get('meta.'.'about'.'.value')" class="mt-2"/>
                    <x-main::input-error :messages="$errors->get('meta.'.'about')" class="mt-2"/>
                </div>
            </x-main::box>
        </section>

    @endsection


    @section('aside')
        <x-main::box>
            <x-main::input-label for="maxUserCreation" value="{{__('max number of creating user')}}"/>

            <x-main::input-text min="-1" type="number" id="maxUserCreation" name="max_user_creation" class="block w-full" :value="old('max_user_creation') ?? $user->getMeta('max_user_creation')->value ?? 0"/>

            <x-main::input-error :messages="$errors->get('max_user_creation')" class="mt-2"/>
        </x-main::box>
        <x-main::box>
            <x-main::input-label for="roles" value="{{__('roles')}}"/>

            <x-main::input-select id="roles" name="roles[]" :multiple="config('site-setting.multiple_role')"
                                  class="block w-full">
                @php($lastUserRoles= old('roles') ? old('roles') : $user->roles->pluck('id')->toArray())
                @foreach($roles as $role)
                    <option value="{{$role->id}}" {{in_array($role->id , $lastUserRoles) ? 'selected' : ''}} >
                        {{$role->title}}
                    </option>

                @endforeach
            </x-main::input-select>

            <x-main::input-error :messages="$errors->get('roles')" class="mt-2"/>
            <x-main::input-error :messages="$errors->get('roles.*')" class="mt-2"/>
        </x-main::box>

        @if(config('site-setting.permission_to_user'))
            <x-main::box>
                <x-main::input-label for="permissions" value="{{__('permissions')}}"/>

                <x-main::input-select id="permissions" name="permissions[]" :multiple="true" class="block w-full">
                    @php($lastUserPermissions= old('permissions') ? old('permissions') : $user->permissions->pluck('id')->toArray())

                    @foreach($permissions as $permission)
                        <option
                            value="{{$permission->id}}" {{in_array($permission->id , $lastUserPermissions) ? 'selected' : ''}} >
                            {{$permission->title}}
                        </option>

                    @endforeach
                </x-main::input-select>

                <x-main::input-error :messages="$errors->get('permissions')" class="mt-2"/>
                <x-main::input-error :messages="$errors->get('permissions.*')" class="mt-2"/>

            </x-main::box>
        @endif

    @endsection

</x-main::admin-editor-layout>
