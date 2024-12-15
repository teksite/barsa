@props(['open'=>true])

<div class="mb-6">
    <div class="flex items-center gap-3">
        <x-main::input.label :value="__('activate')" class="!mb-0 min-w-fit w-fit" for="active"/>
        <x-main::input.checkbox id="active" value="1" name="active" :checked="isset($instance) && $instance->active"/>
    </div>

</div>
<x-main::input.error :messages="$errors->get('active')" class="mt-2"/>

