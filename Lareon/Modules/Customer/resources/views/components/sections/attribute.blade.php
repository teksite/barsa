@props(['value'=>[]])
@php
    $attributes=\Lareon\Modules\Customer\App\Models\CustomerAttributeTitle::query()->with('values')->get()
@endphp

<x-lareon::box>
    <div class="space-y-6">
        @foreach($attributes as $attribute)
            <div class="flex items-center gap-3">
                <x-lareon::input.label :title="$attribute->title" for="value_{{$loop->index}}"/>
                @if(count($attribute->values))
                    <x-lareon::input.select id="value_{{$loop->index}}" class="block w-full select-box" name="attributes[{{$attribute->id}}][]" :multiple="true">
                        @foreach($attribute->values as $attrValue)
                            <option value="{{$attrValue->id}}"
                                {{in_array($attrValue->id ,$value) ? 'selected' : ''}}>
                                {{$attrValue->value}}
                            </option>
                        @endforeach
                    </x-lareon::input.select>
                @endif

            </div>
            <x-lareon::input.error :messages="$errors->get('attributes'.$attribute->id)" class="mt-2"/>
            <x-lareon::input.error :messages="$errors->get('attributes'.$attribute->id .'*')" class="mt-2"/>
        @endforeach
    </div>
    <x-lareon::input.error :messages="$errors->get('attributes')" class="mt-2"/>

</x-lareon::box>
