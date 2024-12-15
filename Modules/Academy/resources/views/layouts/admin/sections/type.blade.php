@props(['open'=>true])
<x-main::accordion.single :title="__('type')" :open="$open">
    <x-main::input.select id="group" class="block w-full" name="type">
            @foreach(\Modules\Academy\Enums\CourseTypeEnum::cases() as $typ)
                <option value="{{$typ->value}}" {{isset($instance) && $instance->type->value == $typ->value ? 'selected' : ''}} >
                    {{__($typ->value)}}
                </option>
            @endforeach
    </x-main::input.select>
    <x-main::input.error :messages="$errors->get('type')" class="mt-2"/>
</x-main::accordion.single>
