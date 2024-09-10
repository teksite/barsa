@php
    if($seoData && $seoData->schema){
        $schema=$seoData->schema;
    }
@endphp
<section>
        <input type="hidden" name="schema[seo_type]" value="Blog" class="block w-full mb-3">
    <div class="mb-3">
        <x-main::input-label value="{{__('title')}}" for="title"/>
        <x-main::input-text id="title" name="schema[title]" class="block w-full mb-3"
                      placeholder="{{__('leave it empty to read from meta title tag or title of the page')}}"
                      value="{{old('schema.title') ?? $schema['title'] ?? ''}}"/>
        <x-main::input-error :messages="$errors->get('schema.title')"/>
    </div>
    <div class="mb-3 ">
        <x-main::input-label value="{{__('schema description')}}" for="schema_description"/>
        <x-main::input-textarea id="schema_description" name="schema[description]"
                          placeholder="{{__('leave it empty to read from meta description tag or excerpt of the page')}}"
                          class="block w-full mb-3">{{old('schema.description') ?? $schema['description'] ?? ''}}</x-main::input-textarea>
        <x-main::input-error :messages="$errors->get('schema.description')"/>
    </div>

</section>
