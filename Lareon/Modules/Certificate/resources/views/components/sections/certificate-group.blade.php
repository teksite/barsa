@props(['open'=>true ,'value'=>null])
@php
    $groups =\Lareon\Modules\Certificate\App\Models\CertificateGroup::all();
@endphp
<div>
    <x-lareon::accordion.box :title="__('group')" :open="true">
        <x-lareon::input.select aria-label="{{__('group')}}" class="block w-full" name="group_id">
            @foreach($groups as $group)
                <option {{ $group->id== $value ? 'selected': ''}}  value="{{$group->id}}">
                    {{$group->title}}
                </option>
            @endforeach
        </x-lareon::input.select>
    </x-lareon::accordion.box>
    <x-lareon::input.error :messages="$errors->get('group_id')" class="mt-2"/>
</div>
