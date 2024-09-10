@php($random=rand(10 , 100))
<x-main::box>
    <x-main::input-label for="relative_user_{{$random}}" :value="__('users')"/>

    <x-main::input-select :multiple="true" id="relative_user_{{$random}}" class="block w-full related_user" name="users[]"></x-main::input-select>
    <x-main::input-error :messages="$errors->get('users')" class="mt-2"/>
    <x-main::input-error :messages="$errors->get('users.*')" class="mt-2"/>

</x-main::box>
