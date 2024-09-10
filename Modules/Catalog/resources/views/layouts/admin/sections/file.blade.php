@props(['open'=>true])

<x-main::accordion-editor :title="__('file')" :open="$open">
    <x-main::input-text id="catalogue_file" class="block w-full" dir="ltr" name="file" :value="old('file') ?? $instance->file ?? ''"/>
    <x-main::input-error :messages="$errors->get('file')" class="mt-2"/>
</x-main::accordion-editor>
