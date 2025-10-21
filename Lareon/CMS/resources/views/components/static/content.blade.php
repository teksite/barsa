@props(['title', 'name','value'=>[], 'placeholder'=>null, 'required'=>false ,'open'=>false ,'accordion'=>false] )
@php($randomItem=rand(100,9999).\Illuminate\Support\Str::random(6).rand(100,9999))
<x-lareon::accordion.box :title="__($title)" :open="$open" :accordion="$accordion">
    <div>
        <div class="grid gap-3 md:grid-cols-2">
            <div class="w-full">
                <x-lareon::input.label :title="__('title')" for="dynamic_title-{{$randomItem}}"/>
                <x-lareon::input.text name="{{$name}}[title]" id="dynamic_title-{{$randomItem}}}" class="block w-full"
                                      :value="$value['title'] ?? ''"/>
            </div>
            <div class="w-full">
                <x-lareon::input.label :title="__('image')" for="dynamic_image-{{$randomItem}}"/>
                <x-lareon::input.text name="{{$name}}[image]" id="dynamic_image-{{$randomItem}}}" class="block w-full"
                                      :value="$value['image'] ?? ''" dir="ltr"/>
            </div>
        </div>
        <div>
            <x-lareon::input.label :title="__('content')" for="dynamic_content-{{$randomItem}}"/>
            <x-lareon::input.textarea name="{{$name}}[content]" id="dynamic_content-{{$randomItem}}}"
                                      class="block w-full">{{$value['content'] ?? ''}}</x-lareon::input.textarea>
        </div>

        <div class="grid gap-3 md:grid-cols-2">
            <div class="w-full">
                <x-lareon::input.label :title="__('link title')" for="dynamic_link_title-{{$randomItem}}"/>
                <x-lareon::input.text name="{{$name}}[link_title]" id="dynamic_link_title-{{$randomItem}}}"
                                      class="block w-full" :value="$value['link_title'] ?? ''"/>
            </div>
            <div class="w-full">
                <x-lareon::input.label :title="__('link url')" for="dynamic_link_url-{{$randomItem}}"/>
                <x-lareon::input.text name="{{$name}}[link_url]" id="dynamic_link_url-{{$randomItem}}}"
                                      class="block w-full" :value="$value['link_url'] ?? ''" dir="ltr"/>
            </div>

        </div>

    </div>
</x-lareon::accordion.box>

