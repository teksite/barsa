@props(['name'=>'team_id' , 'title'=>'team','value'=>null , 'multiple'=>false ])
@php
    $random='teams-select'.rand(1000,9999);
    $teams= \Lareon\Modules\Team\App\Models\Team::query()->select(['id', 'name'])->get();
@endphp

<x-lareon::box>
    <x-lareon::input.label for="{{$random}}" :title="__($title)"/>

    <x-lareon::input.select name="{{$name}}" id="{{$random}}" :multiple="$multiple" class="block w-full">
        @foreach($teams as $team)
            <option value="{{ $team->id }}"
            @if($multiple)
                @selected(in_array($team->id, $value))
                @else
                @selected($team->id == $value)
                @endif >
                {{ $team->name }}
            </option>
        @endforeach
    </x-lareon::input.select>
    <x-lareon::input.error :messages="$errors->get($name)"/>

</x-lareon::box>
