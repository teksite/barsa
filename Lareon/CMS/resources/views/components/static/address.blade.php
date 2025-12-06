@props(['title', 'name','value'=>[], 'placeholder'=>null, 'required'=>false ,'open'=>false ,'accordion'=>false] )
@php($randomItem=rand(100,9999).\Illuminate\Support\Str::random(6).rand(100,9999))
<x-lareon::accordion.box :title="__($title)" :open="$open" :accordion="$accordion">
    <div>
        <div class="grid gap-3 md:grid-cols-2">
            <div class="w-full">
                <x-lareon::input.label :title="__('title')" for="static_title-{{$randomItem}}"/>
                <x-lareon::input.text name="{{$name}}[title]" id="static_title-{{$randomItem}}}" class="block w-full"
                                      :value="$value['title'] ?? ''"/>
            </div>
        </div>
        <div>
            <x-lareon::input.label :title="__('address')" for="static_address-{{$randomItem}}"/>
            <x-lareon::input.textarea name="{{$name}}[address]" id="static_address-{{$randomItem}}}"
                                      class="block w-full">{{$value['address'] ?? ''}}</x-lareon::input.textarea>
        </div>

        <div class="w-full">
            <x-lareon::input.label :title="__('script')" for="script-{{$randomItem}}"/>
            <x-lareon::input.textarea name="{{$name}}[script]" id="script-{{$randomItem}}}"
                                      class="block w-full">{{$value['script'] ?? ''}}</x-lareon::input.textarea>
        </div>


    </div>
</x-lareon::accordion.box>

