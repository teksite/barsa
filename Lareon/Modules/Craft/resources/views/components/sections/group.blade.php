@props(['value'=>null])
@php
    $random='group-single'.rand(1000,9999);
    $groups= \Lareon\Modules\Craft\App\Models\Group::query()->select(['id' ,'title'])->get();
@endphp
<x-lareon::box>
    <x-lareon::input.label for="{{$random}}" :title="__('portfolio groups')"/>
    <x-lareon::input.select name="group_id" id="{{$random}}" :multiple="false" class="block w-full">
        @foreach($groups as $group)
            <option value="{{$group->id}}" @selected($group->id == $value)>
                {{$group->title}}
            </option>
        @endforeach
    </x-lareon::input.select>
    <x-lareon::input.error :messages="$errors->get('group_id')"/>

</x-lareon::box>
