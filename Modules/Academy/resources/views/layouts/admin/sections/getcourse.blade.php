@props(['course','open'=>true])
@php
if(isset($instance)){
    $course=$instance?->course  ?? null;
    $chapters=$course?->chapters ?? collect([]);
}
@endphp
<x-main::accordion-editor :title="__('chapter')" :open="$open">
    <section class="grid gap-6 md:grid-cols-2">
        <div>

            <x-main::input-label for="course_id" :value="__('course')"/>
            <x-main::input-select name="course_id" id="course_id" class="block w-full">
                @isset($course)
                    <option value="{{$course->id}}">{{$course->title}}</option>
                @endisset
            </x-main::input-select>
        </div>
        <div>
            <x-main::input-label for="chapter_id" :value="__('chapter')"/>
            <x-main::input-select name="chapter_id" id="chapter_id" class="block w-full">
                @isset($chapters)
                    @foreach($chapters as $chapter)
                    <option value="{{$chapter->id}}" {{$instance->chapter_id == $chapter->id ? 'selected' : ''}}>{{$chapter->title}}</option>
                    @endforeach
                @endisset
            </x-main::input-select>
        </div>
        <x-main::input-error :messages="$errors->get('course_id')" class="mt-2"/>
        <x-main::input-error :messages="$errors->get('chapter_id')" class="mt-2"/>
    </section>
</x-main::accordion-editor>
