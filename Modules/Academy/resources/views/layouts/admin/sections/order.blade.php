@props(['open'=>true])
<x-main::accordion-editor :title="__('order')" :open="$open">
    <x-main::input-text type="number" min="1" step="1" id="order" class="block w-full" name="order" :value="old('order') ?? $instance->order ?? 1" />
    <x-main::input-error :messages="$errors->get('order')" class="mt-2"/>
</x-main::accordion-editor>
