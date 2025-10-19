@props(['open'=>true ,'accordion'=>false ,'value'=>0])
<div>
    <x-lareon::accordion.box :title="__('is completed')" :open="$open" :accordion="$accordion ?? false">
        <x-lareon::input.select aria-label="{{__('completed')}}" id="is_completed" class="block w-full" name="is_completed">
            @foreach(\Lareon\Modules\Academy\App\Enums\CourseCompletionEnum::cases() as $type)
                <option {{ $type->value == $value ? 'selected': ''}}  value="{{$type->value}}">
                    {{__($type->getName())}}
                </option>
            @endforeach
        </x-lareon::input.select>
    </x-lareon::accordion.box>
    <x-lareon::input.error :messages="$errors->get('is_completed')" class="mt-2"/>
</div>
