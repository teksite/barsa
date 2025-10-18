@props(['value'=>null])

<x-lareon::box>
    <x-lareon::input.label :title="__('result')" for="result_vacancy"/>
    <x-lareon::input.select id="result_vacancy" class="block w-full" name="result">
        @foreach(\Lareon\Modules\Employment\App\Enums\ApplicationStatusEnum::cases() as $status)
            <option value="{{$status->value}}"
                {{$status->value == $value ? 'selected' : ''}}>
                {{__($status->getName())}}
            </option>
        @endforeach
    </x-lareon::input.select>

    <x-lareon::input.error :messages="$errors->get('result')" class="mt-2"/>

</x-lareon::box>
