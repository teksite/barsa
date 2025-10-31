@props(['title', 'name','value'=>[], 'placeholder'=>null, 'required'=>false ,'open'=>false ,'accordion'=>false] )
@php($randomItem=rand(100,9999).\Illuminate\Support\Str::random(6).rand(100,9999))
<x-lareon::accordion.box :title="__($title)" :open="$open" :accordion="$accordion">
    {{$placeholder?? ''}}
  <div>
      <div class="w-full">
          <x-lareon::input.label :title="__('title')" for="static_title-{{$randomItem}}"/>
          <x-lareon::input.text  name="{{$name}}[title]" id="static_title-{{$randomItem}}}" class="block w-full" :value="$value['title'] ?? ''"/>
      </div>

      <div class="grid gap-3 md:grid-cols-3">
          <div class="w-full">
              <x-lareon::input.label :title="__('video')" for="static_video-{{$randomItem}}"/>
              <x-lareon::input.text  name="{{$name}}[video]" id="static_video-{{$randomItem}}}" class="block w-full" :value="$value['video'] ?? ''" dir="ltr"/>
          </div>
          <div class="w-full">
              <x-lareon::input.label :title="__('image')" for="static_image-{{$randomItem}}"/>
              <x-lareon::input.text  name="{{$name}}[image]" id="static_image-{{$randomItem}}}" class="block w-full" :value="$value['image'] ?? ''" dir="ltr"/>
          </div>
          <div class="w-full">
              <x-lareon::input.label :title="__('icon')" for="static_icon-{{$randomItem}}"/>
              <x-lareon::input.text  name="{{$name}}[icon]" id="static_icon-{{$randomItem}}}" class="block w-full" :value="$value['icon'] ?? ''" dir="ltr"/>
          </div>
      </div>
      <div>
          <x-lareon::input.label :title="__('content')" for="static_content-{{$randomItem}}"/>
          <x-lareon::input.textarea  name="{{$name}}[content]" id="static_content-{{$randomItem}}}" class="block w-full">{{$value['content'] ?? ''}}</x-lareon::input.textarea>
      </div>

      <div class="grid gap-3 md:grid-cols-2">
          <div class="w-full">
              <x-lareon::input.label :title="__('link title')" for="static_link_title-{{$randomItem}}"/>
              <x-lareon::input.text  name="{{$name}}[link_title]" id="static_link_title-{{$randomItem}}}" class="block w-full" :value="$value['link_title'] ?? ''"/>
          </div>
          <div class="w-full">
              <x-lareon::input.label :title="__('link url')" for="static_link_url-{{$randomItem}}"/>
              <x-lareon::input.text  name="{{$name}}[link_url]" id="static_link_url-{{$randomItem}}}" class="block w-full" :value="$value['link_url'] ?? ''" dir="ltr"/>
          </div>

      </div>

  </div>
</x-lareon::accordion.box>

