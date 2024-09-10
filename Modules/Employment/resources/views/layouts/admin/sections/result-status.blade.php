<x-main::accordion-editor :title="__('result')" :open="$open">
        <x-main::input-select name="result" class="w-full block">
            @foreach(\Modules\Employment\Enums\DemandResult::cases() as $item)
                <option {{isset($instance) &&  $instance->result == $item->value ? 'selected' : ''}} value="{{$item}}">
                    {{__($item->value)}}
                </option>
            @endforeach

        </x-main::input-select>

        <x-main::input-error :messages="$errors->get('result')" class="mt-2"/>

</x-main::accordion-editor>
