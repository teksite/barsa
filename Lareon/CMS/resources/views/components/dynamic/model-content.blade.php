@props(['name' ,'title', 'required'=>false ,'open'=>false ,'accordion'=>true ,"multiple"=>false , 'selected'=>[], 'model' ,'dataLabel' ,'dataValue' ,'dataSearch' ,'url','model' ] )
@php
    $random='select_dynamic__'.strtolower(\Illuminate\Support\Str::random(4)).rand(1000 ,9999);
    $stringifiedName=arrayToDot($name);
    $requiredMark=$required ? ' <span class="text-red-600">*</spam> ' : '';
    $data=is_array($selected) ? $selected : [$selected] ?? [];
    $items=(new $model)->query()->whereIn('id',$data)->select([$dataValue ,$dataSearch])->get();
@endphp

<div>
    <x-lareon::accordion.box :title="__($title)" :open="$open" :accordion="$accordion">
        <div>
            <div class="grid gap-3 md:grid-cols-2">
                <div class="w-full">
                    <x-lareon::input.label :title="__('title')" for="dynamic_title-{{$random}}"/>
                    <x-lareon::input.text name="{{$name}}[title]" id="dynamic_title-{{$random}}}" class="block w-full"
                                          :value="$value['title'] ?? ''"/>
                </div>
                <div class="w-full">
                    <x-lareon::input.label :title="__('image')" for="dynamic_image-{{$random}}"/>
                    <x-lareon::input.text name="{{$name}}[image]" id="dynamic_image-{{$random}}}" class="block w-full"
                                          :value="$value['image'] ?? ''" dir="ltr"/>
                </div>
            </div>
            <div>
                <x-lareon::input.label :title="__('content')" for="dynamic_content-{{$random}}"/>
                <x-lareon::input.textarea name="{{$name}}[content]" id="dynamic_content-{{$random}}}"
                                          class="block w-full">{{$value['content'] ?? ''}}</x-lareon::input.textarea>
            </div>

            <div class="grid gap-3 md:grid-cols-2">
                <div class="w-full">
                    <x-lareon::input.label :title="__('link title')" for="dynamic_link_title-{{$random}}"/>
                    <x-lareon::input.text name="{{$name}}[link_title]" id="dynamic_link_title-{{$random}}}"
                                          class="block w-full" :value="$value['link_title'] ?? ''"/>
                </div>
                <div class="w-full">
                    <x-lareon::input.label :title="__('link url')" for="dynamic_link_url-{{$random}}"/>
                    <x-lareon::input.text name="{{$name}}[link_url]" id="dynamic_link_url-{{$random}}}"
                                          class="block w-full" :value="$value['link_url'] ?? ''" dir="ltr"/>
                </div>

            </div>

        </div>



    <div class="flex gap-1 items-stretch ">
        <i class="w-fit min-w-fit tkicon fill-none stroke-current border border-zinc-300 h-full" data-icon="cloud"></i>
       <div class="w-full">
           <x-lareon::input.select class="p-0 border-none"
                                   data-value-field="{{$dataValue}}" data-label-field="{{$dataLabel}}" data-search-field="{{$dataSearch}}" data-url="{{$url}}"
                                   :name="$name" id="{{$random}}" :required="$required" {{$attributes->merge(['class'=>'ajax_select'])}} :multiple="$multiple">
               @foreach($items as $item)
                   <option value="{{$item->$dataValue ?? $item[$dataValue]}}" selected>{{$item->$dataSearch ?? $item[$dataSearch]}}</option>
               @endforeach
           </x-lareon::input.select>
       </div>
    </div>
    </x-lareon::accordion.box>
    <x-lareon::input.error :messages="$errors->get($stringifiedName)"/>

</div>
