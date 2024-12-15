@props(['open'=>true])
<x-main::accordion.single :title="__('requirements')" :open="$open">
    <section>
        @php
            $oldRequirements=old('requirements') ?? (isset($instance) && $instance?->requirements ? $instance->requirements->toArray() : [] )??  [];
        @endphp
        <div id="requirement-item">
            @if(count($oldRequirements))
          <fieldset class="fieldset">
              <legend>
                  <h3>
                      {{__('requirements')}}
                  </h3>
              </legend>
              @foreach($oldRequirements as $requirement)
                  <div class="requirementItem"  id="requirementItem-{{$loop->index}}">
                      <div class=" mb-3 flex justify-between items-center gap-6" >
                          <div class="w-full md:w-1/2">
                              <x-main::input.label :value="'#'.$loop->index + 1" for="requirements-{{$loop->index}}"/>

                              <x-main::input.text name="requirements[{{$loop->index}}]" type="text"
                                                  id="requirements-{{$loop->index}}" class="block w-full"
                                                  :value="$requirement ?? ''"/>
                          </div>
                          <button type="button" class="text-red-900 deleteItemBtn"
                                  data-target="requirementItem-{{$loop->index}}">
                              &times;
                          </button>
                      </div>
                      <x-main::input.error :messages="$errors->get('requirements.'.$loop->index)" class="my-2"/>
                      <x-main::input.error :messages="$errors->get('requirements')" class="my-2"/>
                  </div>
              @endforeach
          </fieldset>
            @endif
            <div
                x-data="function handler(){return { fields: [], addNewField(){this.fields.push({ txt1: ''});},removeField(index){ this.fields.splice(index, 1);}}}">
                <div>
                    <template x-data="{'lngth' : document.querySelectorAll('.requirementItem').length}"
                              x-for="(field, index) in fields" :key="index">
                        <div class="requirementItem" x-bind:id="`requirementItem-${index + lngth + 1}`">
                            <div class="my-3 flex justify-between items-center gap-6">
                                <div class="w-full md:w-1/2">
                                    <span x-text="`#${index + lngth + 1}`">

                                    </span>
                                    <label x-text:="`{{__('requirement')}}`"
                                           x-bind:for="`requirements[${index + lngth + 1}]`"
                                           class="block font-medium text-xs text-gray-700 mb-2">{{__('new :title',['title'=>__('requirement')])}}</label>
                                    <x-main::input.text x-bind:id="`requirements[${index + lngth + 1}]`"
                                                        class="block w-full" x-model="field.txt1" type="text"
                                                        x-bind:name="`requirements[${index + lngth + 1}]`"/>
                                </div>
                                <div>
                                    <button type="button" class="text-red-900" @click="removeField(index)">
                                        &times;
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>
                    <div class="my-3">
                        <x-main::button.primary type="button" role="button" title="{{__('add requirement')}}"
                                                id="addQuestion" @click="addNewField()">
                            {{__('add')}}
                        </x-main::button.primary>

                    </div>
                </div>
            </div>
        </div>
        <x-main::input.error :messages="$errors->get('requirements')" class="mt-2"/>

    </section>
</x-main::accordion.single>
