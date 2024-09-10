@props(['open'=>true])
@php
    if(isset($instance)){
        $relativesCourses=$instance?->relatedCourses  ?? collect([]);
    }
@endphp
<x-main::accordion-editor :title="__('related courses')" :open="$open">
    <div class="my-3">
        <x-main::input-select id="relative_courses" :multiple="true" class="block mt-1 w-full"
                              name="relative_courses[]">
            @isset($relativesCourses)

                @foreach($relativesCourses as $related)
                    <option value="{{$related->id}}" selected>{{$related->title}}</option>
                @endforeach
            @endisset

        </x-main::input-select>
        <x-main::input-error :messages="$errors->get('relative_courses')" class="mt-2"/>
    </div>
</x-main::accordion-editor>

