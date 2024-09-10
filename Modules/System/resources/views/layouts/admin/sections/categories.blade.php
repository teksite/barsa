@props(['open'=>true])
<x-main::accordion-editor :title="__('category')" :open="$open">
    <x-main::input-select id="category_id" class="block w-full" name="category_id">
        <option value="" {{isset($instance) && $instance->category_id == null ? 'selected' : ''}} >
            {{__('none')}}
        </option>
            @foreach(\Modules\Blog\Models\Category::all() as $category)
                <option value="{{$category->id}}" {{isset($instance) && $instance->category_id == $category->id ? 'selected' : ''}} >
                    {{$category->title}}
                </option>
            @endforeach
    </x-main::input-select>
    <x-main::input-error :messages="$errors->get('category_id')" class="mt-2"/>
</x-main::accordion-editor>
