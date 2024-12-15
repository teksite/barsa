@props(['open'=>true])
<x-main::accordion.single :title="__('mentor')" :open="$open">
    <x-main::input.text id="mentor" class="block w-full" name="mentor" :value="old('mentor') ?? $instance->mentor ?? ''"/>
    <x-main::input.error :messages="$errors->get('mentor')" class="mt-2"/>
</x-main::accordion.single>
