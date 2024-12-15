@props(['open'=>true])
<x-main::accordion.single :title="__('benefits')" :open="$open">
    <section>
        @php
            $oldBenefits=old('benefits') ?? (isset($instance) && $instance?->benefits ? $instance->benefits->toArray() : isset($instance) && $instance?->meta()?->where('key' ,'benefits')->first()?->value  )??  [];

        @endphp

        <div>
            <x-main::input.label :value="__('image')" for="benefits-image"/>
            <x-main::input.text  dir="ltr"  name="benefits[image]" type="text" id="benefits-image" class="block w-full" :value="$oldBenefits['image'] ?? ''"/>
            <x-main::input.error :messages="$errors->get('benefits.image')" class="my-2"/>

        </div>
        <hr class="my-3">

        <div id="feature-item">
            @if(isset($oldBenefits['items']) && count($oldBenefits['items']))
                <fieldset class="fieldset my-6" >
                    <legend>
                        <h3>{{__('benefits')}}</h3>
                    </legend>
                @foreach($oldBenefits['items'] as $benefit)
                    <div class="benefitItem"  id="benefitItem-{{$loop->index}}">
                        <div class=" mb-3 flex justify-between items-center gap-6" >
                            <div class="w-full">
                                <span class="p">{{'#'.$loop->index + 1}}</span>
                                <x-main::input.label :value="__('title')"  for="benefits-{{$loop->index}}-title"/>
                                <x-main::input.text name="benefits[items][{{$loop->index}}][title]" type="text"
                                                    id="benefits-{{$loop->index}}-title" class="block w-full"
                                                    :value="$benefit['title'] ?? ''"/>
                            </div>
                            <button type="button" class="text-red-900 dark:text-red-600 deleteItemBtn"
                                    data-target="benefitItem-{{$loop->index}}">
                                &times;
                            </button>
                        </div>
                        <x-main::input.error :messages="$errors->get('benefits.'.$loop->index .'title')" class="my-2"/>
                        <x-main::input.error :messages="$errors->get('benefits.items.'.$loop->index .'title')" class="my-2"/>

                    </div>
                @endforeach
                </fieldset>
            @endif
            <div
                x-data="function handler(){return { fields: [], addNewField(){this.fields.push({ txt1: '',txt2:''});},removeField(index){ this.fields.splice(index, 1);}}}">
                <div>
                    <template x-data="{'lngth' : document.querySelectorAll('.benefitItem').length}"
                              x-for="(field, index) in fields" :key="index">
                        <div class="benefitItem" x-bind:id="`benefitItem-${index + lngth + 1}`">
                            <div class="my-3 flex justify-between items-center gap-6">
                                <div class="w-full">
                                    <span x-text="`#${index + lngth + 1}`">

                                    </span>
                                    <label x-text:="`{{__('title')}}`"
                                           x-bind:for="`benefits[${index + lngth + 1}]`"
                                           class="block font-medium text-xs text-gray-700 dark:text-gray-100 mb-2">{{__('new :title',['title'=>__('feature')])}}</label>
                                    <x-main::input.text x-bind:id="`benefits[${index + lngth + 1}]`"
                                                        class="block w-full" x-model="field.txt1" type="text"
                                                        x-bind:name="`benefits[items][${index + lngth + 1}][title]`"/>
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
        <x-main::input.error :messages="$errors->get('benefits')" class="mt-2"/>

    </section>
</x-main::accordion.single>
