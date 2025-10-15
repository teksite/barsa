@props(['open'=>true ,'value'=>[] , 'accordion'=>true])
@php
    $skills=\Lareon\Modules\Skill\App\Models\Skill::query()->cursor()->pluck('title','id')->toArray();
@endphp
<div>
    <x-lareon::accordion.box :title="__('skills')" :open="$open" :accordion="$accordion">
        <select aria-label="{{__('skills')}}" id="skills-box" class="block w-full select-box" name="skills[]" multiple data-creation="true" data-plugin="remove_button">
            @foreach($skills as $id=>$title)
                <option {{ in_array($id , $value) ? 'selected': ''}}  value="{{$id}}">
                    {{$title}}
                </option>
            @endforeach
        </select>
    </x-lareon::accordion.box>
    <x-lareon::input.error :messages="$errors->get('skills')" class="mt-2"/>
    <x-lareon::input.error :messages="$errors->get('skills.*')" class="mt-2"/>
</div>
