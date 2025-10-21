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
    <div class="flex gap-1 items-stretch">
        <i class="w-fit min-w-fit tkicon fill-none stroke-current border border-zinc-300" size="16" data-icon="cloud"></i>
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
