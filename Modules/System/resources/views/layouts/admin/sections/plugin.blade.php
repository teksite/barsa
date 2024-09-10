@props(['open'=>true])
<x-main::accordion-editor :title="__('plugins')" :open="$open">
    <section>
        @php
            $oldPlugins=old('plugins') ?? (isset($instance) && $instance?->plugins ? $instance->plugins->toArray() : (isset($instance) &&  $instance->meta() ? $instance->meta()->where('key' ,'plugins')->first()?->value : [])) ?? [];
        @endphp
        <div id="plugin-item">
            @if(count($oldPlugins))
                @foreach($oldPlugins as $plugin)
                    <div class="pluginItem mb-6"  id="pluginItem-{{$loop->index}}">
                        <fieldset class="border border-slate-200 p-6">
                            <legend>
                                <span class="p">{{'#'.$loop->index + 1}}</span>
                            </legend>

                        <div class=" mb-3 flex justify-between items-center gap-6" >
                            <div class="w-full md:w-1/2">
                                <x-main::input-label :value="__('title')" for="plugin-{{$loop->index}}-title"/>
                                <x-main::input-text name="plugins[{{$loop->index}}][title]" type="text" id="plugin-{{$loop->index}}-title" class="block w-full" :value="$plugin['title'] ?? ''"/>
                            </div>
                                <button type="button" class="text-red-900 dark:text-red-600 deleteItemBtn" target="pluginItem-{{$loop->index}}">
                                    &times;
                                </button>
                        </div>
                        <div class="grid gap-6 lg:grid-cols-3">
                           <div>
                               <x-main::input-label :value="__('icon')"  for="plugin-{{$loop->index}}-icon"/>
                               <x-main::input-text name="plugins[{{$loop->index}}][icon]" type="text" id="plugin-{{$loop->index}}-icon" class="block w-full" :value="$plugin['icon'] ?? ''" dir="ltr" />

                           </div>
                            <div>
                                <x-main::input-label :value="__('featured image')"  for="plugin-{{$loop->index}}-featured_image"/>
                                <x-main::input-text name="plugins[{{$loop->index}}][featured_image]" type="text" id="plugin-{{$loop->index}}-featured_image" class="block w-full" :value="$plugin['featured_image'] ?? ''" dir="ltr" />

                            </div>
                            <div>
                                <x-main::input-label :value="__('video')"  for="plugin-{{$loop->index}}-video"/>
                                <x-main::input-text name="plugins[{{$loop->index}}][video]" type="text" id="plugin-{{$loop->index}}-video" class="block w-full" :value="$plugin['video'] ?? ''" dir="ltr" />
                            </div>
                        </div>
                        <div class="w-full">
                            <x-main::input-label :value="__('description')" for="plugin-{{$loop->index}}-description"/>
                            <x-main::input-textarea id="plugin-{{$loop->index}}-description"
                                                    class="block w-full"
                                                    name="plugins[{{$loop->index}}][description]">{{$plugin['description'] ?? ''}}</x-main::input-textarea>
                        </div>
                        <x-main::input-error :messages="$errors->get('plugins.'.$loop->index .'title')" class="my-2"/>
                        <x-main::input-error :messages="$errors->get('plugins.'.$loop->index .'description')" class="my-2"/>
                        <x-main::input-error :messages="$errors->get('plugins.'.$loop->index .'icon')" class="my-2"/>
                        <x-main::input-error :messages="$errors->get('plugins.'.$loop->index .'featured_image')" class="my-2"/>
                        <x-main::input-error :messages="$errors->get('plugins.'.$loop->index .'video')" class="my-2"/>
                        <x-main::input-error :messages="$errors->get('plugins.'.$loop->index)" class="my-2"/>
                        <x-main::input-error :messages="$errors->get('plugins')" class="my-2"/>
                        </fieldset>
                    </div>
                @endforeach
            @endif
            <div x-data="function handler(){return { fields: [], addNewField(){this.fields.push({ txt1: '', txt2: '', txt3: '', txt4: '', txt5: ''});},removeField(index){ this.fields.splice(index, 1);}}}">
                <div>
                    <template x-data="{'lngth' : document.querySelectorAll('.pluginItem').length}"
                              x-for="(field, index) in fields" :key="index">
                        <div class="pluginItem" x-bind:id="`pluginItem-${index + lngth + 1}`">
                            <div class="my-3 flex justify-between items-center gap-6">
                                <div class="w-full md:w-1/2">
                                    <span x-text="`#${index + lngth + 1}`">

                                    </span>
                                    <label x-text:="`{{__('title')}}`"
                                           x-bind:for="`plugin[${index + lngth + 1}]`"
                                           class="block font-medium text-xs text-gray-700 dark:text-gray-100 mb-2">{{__('new :title',['title'=>__('plugin')])}}</label>
                                    <x-main::input-text x-bind:id="`plugin[${index + lngth + 1}]`"
                                                        class="block w-full" x-model="field.txt1" type="text"
                                                        x-bind:name="`plugins[${index + lngth + 1}][title]`"/>
                                </div>
                                <div>
                                    <button type="button" class="text-red-900 dark:text-red-600"
                                            @click="removeField(index)">
                                        &times;
                                    </button>
                                </div>
                            </div>
                            <div class="grid gap-6 lg:grid-cols-3">
                                <div>
                                    <label x-text:="`{{__('icon')}}`"  x-bind:for="`plugin[${index + lngth + 1}][icon]`"
                                           class="block font-medium text-xs text-gray-700 dark:text-gray-100 mb-2">{{__('icon')}}</label>
                                    <x-main::input-text x-bind:id="`plugin[${index + lngth + 1}][icon]`" class="block w-full" x-model="field.txt2" type="text" x-bind:name="`plugins[${index + lngth + 1}][icon]`" dir="ltr" />
                                </div>
                                <div>
                                    <label x-text:="`{{__('featured image')}}`"  x-bind:for="`plugin[${index + lngth + 1}][featured_image]`"
                                           class="block font-medium text-xs text-gray-700 dark:text-gray-100 mb-2">{{__('featured image')}}</label>
                                    <x-main::input-text x-bind:id="`plugin[${index + lngth + 1}][featured_image]`" class="block w-full" x-model="field.txt3" type="text" x-bind:name="`plugins[${index + lngth + 1}][featured_image]`" dir="ltr" />
                                </div>
                                <div>
                                    <label x-text:="`{{__('video')}}`"  x-bind:for="`plugin[${index + lngth + 1}][video]`"
                                           class="block font-medium text-xs text-gray-700 dark:text-gray-100 mb-2">{{__('video')}}</label>
                                    <x-main::input-text x-bind:id="`plugin[${index + lngth + 1}][video]`" class="block w-full" x-model="field.txt4" type="text" x-bind:name="`plugins[${index + lngth + 1}][video]`" dir="ltr" />
                                </div>

                            </div>

                            <div class="w-full">
                                <x-main::input-label value="{{__('description')}}" x-bind:for="`plugin[${index + lngth + 1}][description]`"/>
                                <x-main::input-editor x-bind:id="`plugin[${index + lngth + 1}][description]`"
                                                  class="block w-full" x-model="field.txt5" type="text"
                                                  x-bind:name="`plugins[${index + lngth + 1}][description]`"></x-main::input-editor>
                            </div>
                        </div>
                    </template>
                    <div class="my-3">
                        <x-main::button-primary type="button" role="button" title="{{__('add plugin')}}"
                                                id="addQuestion" @click="addNewField()">
                            {{__('add')}}
                        </x-main::button-primary>

                    </div>
                </div>
            </div>
        </div>
        <x-main::input-error :messages="$errors->get('plugins')" class="mt-2"/>

    </section>
</x-main::accordion-editor>
