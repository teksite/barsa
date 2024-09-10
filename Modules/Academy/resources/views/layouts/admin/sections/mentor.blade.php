@props(['open'=>true])
<x-main::accordion-editor :title="__('mentor')" :open="$open">
    <x-main::input-text id="mentor" class="block w-full" name="mentor" :value="old('mentor') ?? $instance->mentor ?? config('app.name')"/>
    <x-main::input-error :messages="$errors->get('mentor')" class="mt-2"/>
</x-main::accordion-editor>
