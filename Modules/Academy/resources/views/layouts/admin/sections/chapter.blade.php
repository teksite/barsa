@props(['course','open'=>true])
<x-main::accordion-editor :title="__('chapter')" :open="$open">
    <x-main::input-select id="chapter_id" class="block w-full" name="chapter_id">
            @foreach($course->chapters as $chapter)
                <option value="{{$chapter->id}}" {{isset($instance) && $instance->chapter_id == $chapter->id ? 'selected' : ''}} >
                    {{$chapter->title}}
                </option>
            @endforeach
    </x-main::input-select>
    <x-main::input-error :messages="$errors->get('chapter_id')" class="mt-2"/>
</x-main::accordion-editor>
