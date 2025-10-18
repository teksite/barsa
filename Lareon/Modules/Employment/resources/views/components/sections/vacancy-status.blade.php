@props(['value'=>null])

<x-lareon::box>
    <x-lareon::input.label :title="__('status')" for="status_vacancy"/>
    <x-lareon::input.select id="status_vacancy" class="block w-full" name="status">
        @foreach(\Lareon\Modules\Employment\App\Enums\VacancyStatusEnum::cases() as $status)
            <option value="{{$status->value}}"
                {{$status->value == $value ? 'selected' : ''}}>
                {{__($status->getName())}}
            </option>
        @endforeach
    </x-lareon::input.select>

    <x-lareon::input.error :messages="$errors->get('status')" class="mt-2"/>

</x-lareon::box>
