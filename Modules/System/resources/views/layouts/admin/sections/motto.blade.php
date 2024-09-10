@props(['open'=>true])
@php($random=rand(10 ,1000))
<x-main::accordion-editor :title="__('motto')" :open="$open">
    <x-main::input-text id="motto" class="block w-full"  name="motto" :value="old('motto') ?? $instance->motto ?? ''"/>
            <x-main::input-error :messages="$errors->get('motto')" class="mt-2"/>
</x-main::accordion-editor>

