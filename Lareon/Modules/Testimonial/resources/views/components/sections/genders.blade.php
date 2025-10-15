@props(['name'=>'gender' , 'title'=>'gender','value'=>null , 'multiple'=>false])
@php
    $random='genders-select'.rand(1000,9999);
    $genders= ['male','female'];
@endphp

<x-lareon::box>
    <x-lareon::input.label for="{{$random}}" :title="__($title)"/>
    <x-lareon::input.select name="{{$name}}" id="{{$random}}" :multiple="$multiple" class="block w-full">
        @foreach($genders as $gender)
            <option value="{{ $gender}}"
            @if($multiple)
                @selected(in_array($gender, $value))
            @else
                @selected($gender == $value)
            @endif >
                {{ $gender}}
            </option>
        @endforeach
    </x-lareon::input.select>
    <x-lareon::input.error :messages="$errors->get($name)"/>

</x-lareon::box>
