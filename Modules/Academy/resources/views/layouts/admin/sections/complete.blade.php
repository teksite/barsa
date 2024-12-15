@props(['open'=>true])
<x-main::accordion.single :title="__('is completed')" :open="$open">
    <div class="flex gap-3 items-center">

        <x-main::input.label for="is_completed" class="!mb-0" :value="__('is completed')"/>
        <x-main::input.checkbox id="is_completed"  name="is_completed" value="1" :checked="old('is_completed') =='1' || (isset($instance) && $instance->is_completed == true) "/>

    </div>
    <x-main::input.error :messages="$errors->get('is_completed')" class="mt-2"/>
</x-main::accordion.single>
