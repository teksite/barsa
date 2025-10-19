@props(['open'=>true ,'accordion'=>false ,'value'=>1])
<div>
    <x-lareon::accordion.box :title="__('mentor')" :open="$open" :accordion="$accordion ?? false">
        <x-lareon::input.text name="mentor" :title="__('mentor')" min="0" class="block w-full" :value="$value"/>
    </x-lareon::accordion.box>
    <x-lareon::input.error :messages="$errors->get('mentor')" class="mt-2"/>
</div>
