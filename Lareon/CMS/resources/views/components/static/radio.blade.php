@props(['title', 'name','value'=>null, 'variants'=>[], 'required'=>false ,'open'=>false ,'accordion'=>false ,'inline'=>true] )
@php
$randomItem=rand(100,9999).\Illuminate\Support\Str::random(6).rand(100,9999);

$stringifiedName=dotToArray($name);
@endphp

<x-lareon::accordion.box :title="__($title)" :open="$open" :accordion="$accordion">
    <ul class="{{$inline ? 'flex items-center gap-6 flex-wrap' : 'space-y-3'}}">
        @foreach($variants as $variant)
            @php($rand=rand(100,9999).\Illuminate\Support\Str::random(6).rand(100,9999))
           <li>
               <div class="flex items-center justify-start gap-3">
                   <x-lareon::input.radio name="{{$name}}" :value="$variant['value']" id="{{$randomItem.'-'.$rand}}"
                   :checked="$variant['value'] == $value" />
                   <x-lareon::input.label for="{{$randomItem.'-'.$rand}}" :title="$variant['label']"/>
               </div>
               <x-lareon::input.error :messages="$errors->get($stringifiedName)"/>
           </li>
        @endforeach


    </ul>
</x-lareon::accordion.box>

