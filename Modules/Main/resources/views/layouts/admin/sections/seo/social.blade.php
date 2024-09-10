{{--@php
    if($seoData && $seoData->schema){
        $schema=json_decode($seoData->schema);
    }
@endphp--}}
<section>
    <div class="mb-3 md:w-1/2">
        <x-input-label value="{{__('title')}}" for="sm_title"/>
        <x-input-text id="sm_title" name="socialMedia[title]" class="block w-full mb-3"/>
        <x-input-error :messages="$errors->get('socialMedia.title')"/>
        <p class="text-xs text-gray-700 dark:text-gray-200 "> {{__('leave it empty to read from meta title')}}</p>

    </div>
</section>
