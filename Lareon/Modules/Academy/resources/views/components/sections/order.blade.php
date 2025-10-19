@props(['open'=>true ,'accordion'=>false ,'value'=>1])
<div>
    <x-lareon::accordion.box :title="__('order')" :open="$open" :accordion="$accordion ?? false">
        <x-lareon::input.text type="number" name="order" :title="__('order')" min="0" class="block w-full" :value="$value ?? 1"/>
    </x-lareon::accordion.box>
    <x-lareon::input.error :messages="$errors->get('order')" class="mt-2"/>
</div>
