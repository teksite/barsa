@props(['open'=>true ,'accordion'=>false ,'value'=>0])
<div>
    <x-lareon::accordion.box :title="__('group')" :open="$open" :accordion="$accordion ?? false">
        <x-lareon::input.select aria-label="{{__('completed')}}" id="group_id" class="block w-full" name="group_id">
            @foreach(\Lareon\Modules\Academy\App\Models\CourseGroup::all() as $group)
                <option {{ $group->id == $value ? 'selected': ''}}  value="{{$group->id}}">
                    {{$group->title}}
                </option>
            @endforeach
        </x-lareon::input.select>
    </x-lareon::accordion.box>
    <x-lareon::input.error :messages="$errors->get('group_id')" class="mt-2"/>
</div>
