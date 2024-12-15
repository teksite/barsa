@props(['open'=>true])
<x-main::accordion.single :title="__('properties')" :open="$open">
    <section>
        @php
            $oldBenefits=old('properties') ?? (isset($instance) && $instance?->properties ? $instance->properties->toArray() : [] )??  [];
        @endphp

        <div>
            <x-main::input.label :value="__('image')" for="properties-image"/>
            <x-main::input.text dir="ltr" name="properties[image]" type="text" id="properties-image" class="block w-full" :value="$oldBenefits['image'] ?? ''"/>
            <x-main::input.error :messages="$errors->get('properties.image')" class="my-2"/>

        </div>
        <div id="feature-item">
            @if(isset($oldBenefits['items']) && count($oldBenefits['items']))
                <fieldset class="fieldset my-6" >
                    <legend>
                        <h3>{{__('properties')}}</h3>
                    </legend>
                @foreach($oldBenefits['items'] as $property)
                    <div class="propertyItem"  id="propertyItem-{{$loop->index}}">
                        <div class=" mb-3 flex justify-between items-center gap-6" >
                            <div class="w-full md:w-1/2">
                                <span class="p">{{'#'.$loop->index + 1}}</span>
                                <x-main::input.label :value="__('title')"  for="properties-{{$loop->index}}-title"/>
                                <x-main::input.text name="properties[items][{{$loop->index}}][title]" type="text"
                                                    id="properties-{{$loop->index}}-title" class="block w-full"
                                                    :value="$property['title'] ?? ''"/>
                            </div>
                            <button type="button" class="text-red-900 dark:text-red-600 deleteItemBtn"
                                    target="propertyItem-{{$loop->index}}">
                                &times;
                            </button>
                        </div>
                        <x-main::input.error :messages="$errors->get('properties.'.$loop->index .'title')" class="my-2"/>
                        <x-main::input.error :messages="$errors->get('properties.items.'.$loop->index .'title')" class="my-2"/>

                    </div>
                @endforeach
                </fieldset>
            @endif
            <div
                x-data="function handler(){return { fields: [], addNewField(){this.fields.push({ txt1: '',txt2:''});},removeField(index){ this.fields.splice(index, 1);}}}">
                <div>
                    <template x-data="{'lngth' : document.querySelectorAll('.propertyItem').length}"
                              x-for="(field, index) in fields" :key="index">
                        <div class="propertyItem" x-bind:id="`propertyItem-${index + lngth + 1}`">
                            <div class="my-3 flex justify-between items-center gap-6">
                                <div class="w-full md:w-1/2">
                                    <span x-text="`#${index + lngth + 1}`">

                                    </span>
                                    <label x-text:="`{{__('title')}}`"
                                           x-bind:for="`properties[${index + lngth + 1}]`"
                                           class="block font-medium text-xs text-gray-700 dark:text-gray-100 mb-2">{{__('new :title',['title'=>__('feature')])}}</label>
                                    <x-main::input.text x-bind:id="`properties[${index + lngth + 1}]`"
                                                        class="block w-full" x-model="field.txt1" type="text"
                                                        x-bind:name="`properties[items][${index + lngth + 1}][title]`"/>
                                </div>
                                <div>
                                    <button type="button" class="text-red-900 dark:text-red-600"
                                            @click="removeField(index)">
                                        &times;
                                    </button>
                                </div>
                            </div>

                    </template>
                    <div class="my-3">
                        <x-main::button.primary type="button" role="button" title="{{__('add title')}}"
                                                id="addQuestion" @click="addNewField()">
                            {{__('add')}}
                        </x-main::button.primary>

                    </div>
                </div>
            </div>
        </div>
        <x-main::input.error :messages="$errors->get('properties')" class="mt-2"/>

    </section>
</x-main::accordion.single>
