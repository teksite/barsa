@props(['open'=>true])

<x-main::accordion-editor :title="__('tag')" :open="$open">

    <x-main::input-select id="tags-box" class="block w-full select-box" name="tags[]" :multiple="true" creation="true">
        @php
            if(isset($instance)){
                        $tgs = array_merge((old('tags') ?? []),$instance->tags->pluck('title')->toArray() );
              }else{
                    $tgs = old('tags') ?? [];
                }
        @endphp
        @foreach(\Modules\Main\Models\Tag::all() as $tag)
            <option {{in_array($tag->title , $tgs) ? 'selected': ''}} value="{{$tag->title}}">
                {{$tag->title}}
            </option>
        @endforeach
    </x-main::input-select>
    <x-main::input-error :messages="$errors->get('tags')" class="mt-2"/>
</x-main::accordion-editor>
