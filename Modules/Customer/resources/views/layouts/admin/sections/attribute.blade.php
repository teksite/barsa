@props(['open'=>true])
@php
    $attributes=\Modules\Customer\Models\CustomerAttributeTitle::query()->with('values')->get()
@endphp
<x-main::accordion.single :title="$title" :open="$open">
    @foreach($attributes as $attribute)
        <div class="mb-6">
            <div class="flex items-center gap-3">
                <x-main::input.label :value="$attribute->title" class="!mb-0 min-w-fit w-fit" for="value_{{$loop->index}}"/>
                @if(count($attribute->values))
                    <x-main::input.select id="value_{{$loop->index}}" class="block w-full select-box"  name="attributes[{{$attribute->id}}][]" :multiple="true">
                    @foreach($attribute->values as $value)
                        <option value="{{$value->id}}"  {{isset($instance) && in_array($value->id ,$instance->attributeValueIds()) ? 'selected' : ''}}>
                            {{$value->value}}
                        </option>
                    @endforeach
                    </x-main::input.select>
                @endif

            </div>
            <x-main::input.error :messages="$errors->get('attributes'.$attribute->id)" class="mt-2"/>
            <x-main::input.error :messages="$errors->get('attributes'.$attribute->id .'*')" class="mt-2"/>
        </div>
    @endforeach
        <x-main::input.error :messages="$errors->get('attributes')" class="mt-2"/>

</x-main::accordion.single>
