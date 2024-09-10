@props(['multiple'=>false])
@php
    if (!cache()->has('allPermissions')) {
               cache()->put('allPermissions', \App\Models\Permission::all(), now()->addYears(2));
    }
    $permissions = cache()->get('allPermissions');
@endphp
<x-main::box>
    <x-main::input-label for="permissions" :value="__('permissions')"/>

    <x-main::input-select id="relative_courses" class="block mt-1 w-full" name="permissions[]" :multiple="$multiple" >
        @foreach($permissionss as $permissions)
            <option value="{{$ermissions->id}}" {{old('permissions')==$permissions->id  ? 'selected':''}}>{{$permissions->title}}</option>
        @endforeach

    </x-main::input-select>
    <x-main::input-error :messages="$errors->get('permissions')" class="mt-2"/>
    <x-main::input-error :messages="$errors->get('permissions.*')" class="mt-2"/>
</x-main::box>
