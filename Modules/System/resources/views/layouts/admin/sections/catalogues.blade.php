@props(['open'=>true])
<x-main::accordion-editor :title="__('catalogue')" :open="$open">
    <x-main::input-select id="catalogue_id" class="block w-full" name="catalog_id">
        <option value="" {{isset($instance) && $instance->catalogue_id == null ? 'selected' : ''}} >
            {{__('none')}}
        </option>
            @foreach(\Modules\Catalog\Models\Catalog::all() as $catalogue)
                <option value="{{$catalogue->id}}" {{isset($instance) && $instance->catalog_id == $catalogue->id ? 'selected' : ''}} >
                    {{$catalogue->title}}
                </option>
            @endforeach
    </x-main::input-select>
    <x-main::input-error :messages="$errors->get('catalogue_id')" class="mt-2"/>
</x-main::accordion-editor>
