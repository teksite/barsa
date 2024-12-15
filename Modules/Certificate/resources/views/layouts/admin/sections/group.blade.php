@props(['open'=>true])
<x-main::accordion.single :title="__('groups')" :open="$open">
    <x-main::input.select id="group" class="block w-full" name="group_id">
            @foreach(\Modules\Certificate\Models\CertificateGroup::all() as $group)
                <option value="{{$group->id}}" {{isset($instance) && $instance->group_id == $group->id ? 'selected' : ''}} >
                    {{$group->title}}
                </option>
            @endforeach
    </x-main::input.select>
    <x-main::input.error :messages="$errors->get('group')" class="mt-2"/>
</x-main::accordion.single>
