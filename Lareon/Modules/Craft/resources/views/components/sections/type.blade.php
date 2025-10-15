@props(['value'=>'graphic'])
@php
    $random='type-select'.rand(1000,9999);
    $types= ['web','graphic','application','video'];
@endphp
<x-lareon::box>
    <x-lareon::input.label for="{{$random}}" :title="__('type')"/>
    <x-lareon::input.select name="type" id="{{$random}}" :multiple="false" class="block w-full">
        @foreach($types as $type)
            <option value="{{$type}}" @selected($type == $value)>
                {{$type}}
            </option>
        @endforeach
    </x-lareon::input.select>
    <x-lareon::input.error :messages="$errors->get('type')"/>
</x-lareon::box>
