@props(['course','open'=>true])
<x-main::accordion-editor :title="__('chapter')" :open="$open">
    <section>
        @php
            $oldChapters=old('chapters') ?? (isset($instance?->chapters) ? $instance->chapters()->get(['id','title'])->toArray() : collect([['title'=>__('new chapter') ,'id'=>null]]) )??  collect(['title'=>__('new chapter') ,'id'=>null]);
        @endphp
        <div id="chapter-item">
            @if(count($oldChapters))
                @foreach($oldChapters as $chapter)

                    <div class="chapterItem"  id="chapterItem-{{$loop->index}}">
                        <div class=" mb-3 flex justify-start items-center gap-6" >
                            <div class="w-full">
                                <x-main::input-label :value="__('chapter title') . '#'.$loop->index + 1"
                                                     for="chapterItem-{{$loop->index}}-title"/>
                                <x-main::input-text name="chapters[{{$loop->index}}][title]" type="text"
                                                    id="chapterItem-{{$loop->index}}-title" class="block w-full"
                                                    :value="$chapter['title'] ?? ''"/>
                                <input type="hidden" name="chapters[{{$loop->index}}][id]" value="{{$chapter['id'] ?? null}}">
                            </div>
                          @if($loop->index != 0)
                                <button type="button" class="text-red-900 dark:text-red-600 deleteItemBtn"
                                        target="chapterItem-{{$loop->index}}">
                                    &times;
                                </button>
                          @endif
                        </div>
                        <x-main::input-error :messages="$errors->get('chapters.'.$loop->index .'title')" class="my-2"/>
                        <x-main::input-error :messages="$errors->get('chapters.'.$loop->index .'id')" class="my-2"/>
                        <x-main::input-error :messages="$errors->get('chapters.'.$loop->index)" class="my-2"/>
                    </div>
                @endforeach
            @else
                <div class="w-full chapterItem">
                    <x-main::input-label :value="__('chapter title') . '#1'" for="chapterItem-title"/>
                    <x-main::input-text name="chapters[]" type="text" id="chapterItem-title" class="block w-full"
                                        :value="old('chapter.0') ?? __('chapter') .' 1' "/>
                    <input type="hidden" name="chapters[]['id]" value="{{$chapter['id'] ?? null}}">

                    <x-main::input-error :messages="$errors->get('chapters.0')" class="mt-2"/>

                </div>
            @endif
            <div
                x-data="function handler(){return { fields: [], addNewField(){this.fields.push({ txt1: ''});},removeField(index){ this.fields.splice(index, 1);}}}">
                <div>
                    <template x-data="{'lngth' : document.querySelectorAll('.chapterItem').length}"
                              x-for="(field, index) in fields" :key="index">
                        <div class="chapterItem" x-bind:id="`chapterItem-${index + lngth + 1}`">
                            <div class="my-3 flex justify-start items-center gap-6">
                                <div class="w-full">
                                    <label x-text:="`{{__('chapter title')}} #${index + lngth + 1}`"
                                           x-bind:for="`chapters[${index + lngth + 1}]`"
                                           class="block font-medium text-xs text-gray-700 dark:text-gray-100 mb-2">{{__('new :title',['title'=>__('chapter')])}}</label>
                                    <x-main::input-text x-bind:id="`chapters[${index + lngth + 1}]`"
                                                        class="block w-full" x-model="field.txt1" type="text"
                                                        x-bind:name="`chapters[${index + lngth + 1}][title]`"/>
                                    <input type="hidden" value="" x-bind:name="`chapters[${index + lngth + 1}][id]`">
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
                        <x-main::button-primary type="button" role="button" title="{{__('add question')}}"
                                                id="addQuestion" @click="addNewField()">
                            {{__('add')}}
                        </x-main::button-primary>

                    </div>
                </div>
            </div>
        </div>
        <x-main::input-error :messages="$errors->get('chapters')" class="mt-2"/>

    </section>
</x-main::accordion-editor>
