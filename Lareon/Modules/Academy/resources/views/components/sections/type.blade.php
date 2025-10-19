@props(['open'=>true ,'accordion'=>false ,'value'=>0])
<div>
    <x-lareon::accordion.box :title="__('type')" :open="$open" :accordion="$accordion ?? false">
        <x-lareon::input.select aria-label="{{__('type')}}" id="type" class="block w-full" name="type">
            @foreach(\Lareon\Modules\Academy\App\Enums\TypeEnum::cases() as $type)
                <option {{ $type->value == $value ? 'selected': ''}}  value="{{$type->value}}">
                    {{__($type->getName())}}
                </option>
            @endforeach
        </x-lareon::input.select>
    </x-lareon::accordion.box>
    <x-lareon::input.error :messages="$errors->get('type')" class="mt-2"/>
</div>
