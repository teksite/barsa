@props(['parent' , 'open'=>true ])


<x-main::accordion-editor :title="__('group')" :open="$open">
    <x-main::input-select id="solution_group" class="block w-full" name="group_id">
        <option value="">{{__('none')}}</option>

        @foreach($parent->groups as $group)
            <option value="{{$group->id}}" {{isset($instance) && $instance->group_id == $group->id ? 'selected': ''}}>
                {{$group->title}}
            </option>
        @endforeach
    </x-main::input-select>
    <x-main::input-error :messages="$errors->get('group_id')" class="mt-2"/>
</x-main::accordion-editor>
