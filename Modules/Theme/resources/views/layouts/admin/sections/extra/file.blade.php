@props(['open'=>"true",'label','key' ,'file'=>null])
@php
    $random=rand(10,1000);
    $data=old('metaFile.'.$key) ??  $file  ?? [];
@endphp
<div>
    <x-main::accordion.single :title="$label" :open="$open">
      <fieldset class="fieldset">
          <legend>
              <h4>
                  {{__('file')}}
              </h4>
          </legend>
          <p class="text-sm">
              {{__('title and url are both required, if one of theme is missed, the whole data will be deleted from the database or not saved')}}
          </p>
         <div class="mb-3 md:w-1/2">
             <x-main::input.label :value="__('title')" for="title-{{$random}}" />
             <x-main::input.text class="block w-full mt-3" id="title-{{$random}}" name="metaFile[{{$key}}][title]" :value="old('metaFile.'.$key.'.title') ?? $data['title'] ?? ''"/>
         </div>
          <div class="mb-3">
              <x-main::input.label :value="__('url')" for="url-{{$random}}" />
              <x-main::input.text class="block w-full mt-3" id="url-{{$random}}" name="metaFile[{{$key}}][url]"  :value="old('metaFile.'.$key.'.url') ?? $data['url'] ?? ''"/>
          </div>
          <div class="mb-3">
              <x-main::input.label :value="__('featured image')" for="featured_image-{{$random}}" />
              <x-main::input.text dir="ltr" class="block w-full mt-3" id="featured_image-{{$random}}" name="metaFile[{{$key}}][featured_image]" :value="old('metaFile.'.$key.'.featured_image') ?? $data['featured_image'] ?? ''"/>
          </div>

      </fieldset>
    </x-main::accordion.single>
    <x-main::input.error :messages="$errors->get('metaFile.'.$key.'.title')" class="mt-2"/>
    <x-main::input.error :messages="$errors->get('metaFile.'.$key.'.url')" class="mt-2"/>
    <x-main::input.error :messages="$errors->get('metaFile.'.$key.'.featured_image')" class="mt-2"/>
</div>
