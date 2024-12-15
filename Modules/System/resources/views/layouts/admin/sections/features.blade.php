@props(['open'=>true])
<x-main::accordion.single :title="__('advantages')" :open="$open">
    <section>
        @php
            $oldFeatures=old('features') ?? (isset($instance) && $instance?->features ? $instance->features->toArray() : [] )??  [];
        @endphp
        <div>
            <x-main::input.label :value="__('advantage title')" for="feature-title"/>
            <x-main::input.text name="features[title]" type="text" id="feature-title" class="block w-full" :value="$oldFeatures['title'] ?? ''"/>
            <x-main::input.error :messages="$errors->get('features.title')" class="my-2"/>

        </div>
        <hr class="my-3">
        <div id="feature-item">
            @if(count($oldFeatures) && isset($oldFeatures['items']))
                <fieldset class="fieldset my-6" >
                    <legend>
                        <h3>{{__('advantages')}}</h3>
                    </legend>
                @foreach($oldFeatures['items'] as $feature)
                    <div class="featuresItem"  id="featuresItem-{{$loop->index}}">
                        <div class=" mb-3 flex justify-between items-center gap-6" >
                            <div class="w-full md:w-1/2">
                                <span class="p">{{'#'.$loop->index + 1}}</span>
                                <x-main::input.label :value="__('title')"
                                                     for="features-{{$loop->index}}-title"/>
                                <x-main::input.text name="features[items][{{$loop->index}}][title]" type="text"
                                                    id="features-{{$loop->index}}-title" class="block w-full"
                                                    :value="$feature['title'] ?? ''"/>
                            </div>
                            <button type="button" class="text-red-900 dark:text-red-600 deleteItemBtn"
                                    target="featuresItem-{{$loop->index}}">
                                &times;
                            </button>
                        </div>
                        <div class="w-full">
                            <x-main::input.label :value="__('title')" for="features-{{$loop->index}}-title"/>
                            <x-main::input.textarea id="features-{{$loop->index}}-title"
                                                    class="block w-full"
                                                    name="features[items][{{$loop->index}}][content]">{{$feature['content'] ?? ''}}</x-main::input.textarea>
                        </div>
                        <div class="w-full">
                            <x-main::input.label :value="__('image')"
                                                 for="features-{{$loop->index}}-image"/>
                            <x-main::input.text name="features[items][{{$loop->index}}][image]" type="text"
                                                id="features-{{$loop->index}}-image" class="block w-full" dir="ltr"
                                                :value="$feature['image'] ?? ''"/>
                        </div>
                        <x-main::input.error :messages="$errors->get('features.'.$loop->index .'title')" class="my-2"/>
                        <x-main::input.error :messages="$errors->get('features.'.$loop->index .'content')" class="my-2"/>
                        <x-main::input.error :messages="$errors->get('features.'.$loop->index .'image')" class="my-2"/>
                        <x-main::input.error :messages="$errors->get('features.'.$loop->index)" class="my-2"/>
                    </div>
                @endforeach
                </fieldset>
            @endif
            <div
                x-data="function handler(){return { fields: [], addNewField(){this.fields.push({ txt1: '',txt2:'' , $txt3:''});},removeField(index){ this.fields.splice(index, 1);}}}">
                <div>
                    <template x-data="{'lngth' : document.querySelectorAll('.featuresItem').length}"
                              x-for="(field, index) in fields" :key="index">
                        <div class="featuresItem" x-bind:id="`featuresItem-${index + lngth + 1}`">
                            <div class="my-3 flex justify-between items-center gap-6">
                                <div class="w-full md:w-1/2">
                                    <span x-text="`#${index + lngth + 1}`">

                                    </span>
                                    <label x-text:="`{{__('title')}}`"
                                           x-bind:for="`features[items][${index + lngth + 1}]`"
                                           class="block font-medium text-xs text-gray-700 dark:text-gray-100 mb-2">{{__('new :title',['title'=>__('feature')])}}</label>
                                    <x-main::input.text x-bind:id="`features[items][${index + lngth + 1}]`"
                                                        class="block w-full" x-model="field.txt1" type="text"
                                                        x-bind:name="`features[items][${index + lngth + 1}][title]`"/>
                                </div>
                                <div>
                                    <button type="button" class="text-red-900 dark:text-red-600"
                                            @click="removeField(index)">
                                        &times;
                                    </button>
                                </div>
                            </div>
                            <div class="w-full">
                                <x-main::input.label value="{{__('content')}}"
                                                     x-bind:for="`features[items][${index + lngth + 1}][content]`"/>
                                <x-main::input.textarea x-bind:id="`features[items][${index + lngth + 1}][content]`"
                                                        class="block w-full" x-model="field.txt2" type="text"
                                                        x-bind:name="`features[items][${index + lngth + 1}][content]`"></x-main::input.textarea>
                            </div>
                            <div class="w-full">
                                <label x-text:="`{{__('image')}}`"
                                       x-bind:for="`features[items][${index + lngth + 1}]-image`"
                                       class="block font-medium text-xs text-gray-700 dark:text-gray-100 mb-2">{{__('new :title',['title'=>__('feature')])}}</label>
                                <x-main::input.text x-bind:id="`features[items][${index + lngth + 1}]-image`"
                                                    class="block w-full" x-model="field.txt3" type="text"
                                                    x-bind:name="`features[items][${index + lngth + 1}][image]`"/>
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
        <x-main::input.error :messages="$errors->get('features')" class="mt-2"/>

    </section>
</x-main::accordion.single>
