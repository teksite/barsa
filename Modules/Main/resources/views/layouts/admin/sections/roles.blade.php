@php use Modules\Main\Models\Role; @endphp
@props(['multiple'=>false ,'none'=>false])
@php
    if (!cache()->has('allRoles')) {
               cache()->put('allRoles', Role::query()->select(['id','title'])->get(), now()->addYears(2));
    }
    $roles = cache()->get('allRoles');
@endphp
<x-main::box>
    <x-main::input-label for="roles" :value="__('roles')"/>

    <x-main::input-select id="relative_courses" class="block mt-1 w-full" name="roles[]" :multiple="$multiple" >
        @if($none)
            <option value="">{{__('none')}}</option>
        @endif
        @foreach($roles as $role)
            <option value="{{$role->id}}" {{old('role')==$role->id  ? 'selected':''}}>{{$role->title}}</option>
        @endforeach

    </x-main::input-select>
    <x-main::input-error :messages="$errors->get('roles')" class="mt-2"/>
    <x-main::input-error :messages="$errors->get('roles.*')" class="mt-2"/>

</x-main::box>
