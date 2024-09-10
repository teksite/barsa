@props(['open'=>true])
<x-main::accordion-editor :title="__('advantages')" :open="$open">
        <section>
            @php
                $oldAdvantages=old('advantages') ?? (isset($instance) && $instance?->advantages ? $instance->advantages->toArray() : [] )??  [];
            @endphp
            <div id="advantage-item">
                @if(count($oldAdvantages))
                    @foreach($oldAdvantages as $advantage)
                        <div class="advantageItem"  id="advantageItem-{{$loop->index}}">
                            <div class=" mb-3 flex justify-between items-center gap-6" >
                                <div class="w-full md:w-1/2">
                                    <span class="p">{{'#'.$loop->index + 1}}</span>
                                    <x-main::input-label :value="__('advantage')" for="advantages-{{$loop->index}}"/>

                                    <x-main::input-text name="advantages[{{$loop->index}}]" type="text"
                                                        id="advantages-{{$loop->index}}" class="block w-full"
                                                        :value="$advantage ?? ''"/>
                                </div>
                                <button type="button" class="text-red-900 dark:text-red-600 deleteItemBtn"
                                        target="advantageItem-{{$loop->index}}">
                                    &times;
                                </button>
                            </div>
                            <x-main::input-error :messages="$errors->get('advantages.'.$loop->index)" class="my-2"/>
                            <x-main::input-error :messages="$errors->get('advantages')" class="my-2"/>
                        </div>
                    @endforeach
                @endif
                <div
                    x-data="function handler(){return { fields: [], addNewField(){this.fields.push({ txt1: ''});},removeField(index){ this.fields.splice(index, 1);}}}">
                    <div>
                        <template x-data="{'lngth' : document.querySelectorAll('.advantageItem').length}"
                                  x-for="(field, index) in fields" :key="index">
                            <div class="advantageItem" x-bind:id="`advantageItem-${index + lngth + 1}`">
                                <div class="my-3 flex justify-between items-center gap-6">
                                    <div class="w-full md:w-1/2">
                                    <span x-text="`#${index + lngth + 1}`">

                                    </span>
                                        <label x-text:="`{{__('advantage')}}`"
                                               x-bind:for="`advantages[${index + lngth + 1}]`"
                                               class="block font-medium text-xs text-gray-700 dark:text-gray-100 mb-2">{{__('new :title',['title'=>__('advantage')])}}</label>
                                        <x-main::input-text x-bind:id="`advantages[${index + lngth + 1}]`"
                                                            class="block w-full" x-model="field.txt1" type="text"
                                                            x-bind:name="`advantages[${index + lngth + 1}]`"/>
                                    </div>
                                    <div>
                                        <button type="button" class="text-red-900 dark:text-red-600"
                                                @click="removeField(index)">
                                            &times;
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>
                        <div class="my-3">
                            <x-main::button-primary type="button" role="button" title="{{__('add advantage')}}"
                                                    id="addQuestion" @click="addNewField()">
                                {{__('add')}}
                            </x-main::button-primary>

                        </div>
                    </div>
                </div>
            </div>
            <x-main::input-error :messages="$errors->get('advantages')" class="mt-2"/>

        </section>
    </x-main::accordion-editor>
