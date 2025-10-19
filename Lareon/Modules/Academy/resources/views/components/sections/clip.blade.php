@props(['instance'=>null, 'data'=>null , 'value'=>[] ])
@php
     $random=rand(10,1000)
@endphp
<div>
    <x-lareon::accordion.box :title="__('clips')" :open="$open" :accordion="$accordion ?? false">
        <section>
            <div id="dynamic-items-section">

                @foreach($value ?? [] as $item)
                    @php($rand=$random.rand(10,9999))
                    <div class="dynamicItemContent" id="dynamicItemContent-{{$rand}}-{{$loop->index}}">
                        <fieldset class="fieldset">
                            <legend>
                                <span class="p px-3">{{'#'.$loop->index + 1}}</span>
                            </legend>
                            <div class=" mb-3 flex justify-between items-center gap-6">
                                <div class="w-full md:w-1/2">
                                    <x-lareon::input.label :value="__('title')"
                                                         for="dynamic-item-{{$rand}}-{{$loop->index}}-title"/>
                                    <x-lareon::input.text name="clips[{{$loop->index}}][title]" type="text"
                                                        id="dynamic-clip-{{$rand}}-{{$loop->index}}-title"
                                                        class="block w-full" :value="$item['title'] ?? ''"/>
                                </div>
                                <div class="w-full md:w-1/2">
                                    <x-lareon::input.label :value="__('seconds')"
                                                         for="dynamic-item-{{$rand}}-{{$loop->index}}-second"/>
                                    <x-lareon::input.text name="clips[{{$loop->index}}][seconds]" type="number"
                                                        id="dynamic-clip-{{$rand}}-{{$loop->index}}-second"
                                                        class="block w-full" :value="$item['seconds'] ?? ''"/>
                                </div>
                                <button type="button" class="text-red-900 dark:text-red-600 deleteItemBtn"
                                        data-target="dynamicItemContent-{{$rand}}-{{$loop->index}}">
                                    &times;
                                </button>
                            </div>
                            <div class="w-full">
                                <x-lareon::input.label :value="__('description')"
                                                     for="dynamic-item-{{$rand}}-{{$loop->index}}-description"/>
                                <x-lareon::input.textarea name="clips[{{$loop->index}}][description]"
                                                        id="dynamic-clip-{{$rand}}-{{$loop->index}}-description"
                                                        class="block w-full">{{$item['description']}}</x-lareon::input.textarea>
                            </div>
                            <x-lareon::input.error :messages="$errors->get('clips.*.title')" class="my-2"/>
                            <x-lareon::input.error :messages="$errors->get('clips.*.second')" class="my-2"/>
                            <x-lareon::input.error :messages="$errors->get('clips.*.description')" class="my-2"/>
                        </fieldset>
                    </div>
                @endforeach

                <div
                    x-data="function handler(){return { fields: [], addNewField(){this.fields.push({ txt1: '',txt2:'',txt3:''});},removeField(index){ this.fields.splice(index, 1);}}}">
                    <div>
                        <template x-data="{'lngth' : document.querySelectorAll('.dynamicItemContent').length}"
                                  x-for="(field, index) in fields" :key="index">
                            <div class="dynamicItemContent" x-bind:id="`dynamicItemContent-${index + lngth + 1}`">
                                <fieldset class="fieldset bg-slate-50">
                                    <legend>
                                        <span class="px-3" x-text="`#${index + lngth + 1}`"></span>
                                    </legend>

                                    <div class="my-3 flex justify-between items-center gap-6">
                                        <div class="w-full md:w-1/2">
                                            <label x-text:="`{{__('title')}}`"
                                                   x-bind:for="`clips[${index + lngth + 1}][title]`"
                                                   class="block font-medium text-xs text-gray-700">{{__('new :title',['title'=>__('feature')])}}</label>
                                            <x-lareon::input.text x-bind:for="`clips[${index + lngth + 1}][seconds]`"
                                                                class="block w-full" x-model="field.txt1" type="text"
                                                                x-bind:name="`clips[${index + lngth + 1}][title]`"/>
                                        </div>
                                        <div class="w-full md:w-1/2">
                                            <label x-text:="`{{__('seconds')}}`"
                                                   x-bind:for="`clips[${index + lngth + 1}][image]`"
                                                   class="block font-medium text-xs text-gray-700">{{__('new :title',['title'=>__('feature')])}}</label>
                                            <x-lareon::input.text x-bind:id="`clips[${index + lngth + 1}][image]`"
                                                                class="block w-full" x-model="field.txt2" type="number"
                                                                x-bind:name="`clips[${index + lngth + 1}][seconds]`"
                                                                dir="ltr"/>
                                        </div>
                                        <div>
                                            <button type="button" class="text-red-900 dark:text-red-600"
                                                    @click="removeField(index)">
                                                &times;
                                            </button>
                                        </div>

                                    </div>
                                    <div class="w-full">
                                        <label x-text:="`{{__('description')}}`"
                                               x-bind:for="`clips[${index + lngth + 1}][description]`"
                                               class="block font-medium text-xs text-gray-700">{{__('new :title',['title'=>__('description')])}}</label>
                                        <x-lareon::input.textarea x-bind:id="`clips[${index + lngth + 1}][description]`"
                                                                class="block w-full" x-model="field.txt3"
                                                                x-bind:name="`clips[${index + lngth + 1}][description]`"></x-lareon::input.textarea>
                                    </div>
                                </fieldset>
                            </div>
                        </template>
                        <div class="my-3">
                            <x-lareon::button.primary type="button" role="button" title="{{__('add title')}}"
                                                    id="addDynamicContent" @click="addNewField()">
                                {{__('add')}}
                            </x-lareon::button.primary>

                        </div>
                    </div>
                </div>
            </div>
        </section>
    </x-lareon::accordion.box>
</div>
