@php
    if($seoData && $seoData->schema){
        $schema=$seoData->schema;
    }
@endphp
<section>
    <div class="mb-3 md:w-1/2">
        <input type="hidden" name="schema[seo_type]" value="Article" class="block w-full mb-3">
        <x-main::input-label value="{{__('specific type')}}" for="seo_type"/>
        <x-main::input-select id="seo_type" name="schema[type]" class="block w-full mb-3">
            @foreach(config('seoschema.pageType.Article') as $key=>$description)
                <option value="{{$key}}" {{isset($schema['type']) && $schema['type'] ==$key ? 'selected':''}}>
                    <span class="font-bold">{{__($key)}}</span>
                </option>
            @endforeach
        </x-main::input-select>
        <x-main::input-error :messages="$errors->get('schema.type')"/>
    </div>
    <div class="mb-3">
        <x-main::input-label value="{{__('headline')}}" for="schema_headline"/>
        <x-main::input-text id="schema_headline" name="schema[headline]" class="block w-full mb-3"
                      placeholder="{{__('leave it empty to read from meta title tag or title of the page')}}"
                      value="{{old('schema.headline') ?? $schema['headline'] ?? ''}}"/>
        <x-main::input-error :messages="$errors->get('schema.headline')"/>
    </div>
    <div class="mb-3 ">
        <x-main::input-label value="{{__('schema description')}}" for="schema_description"/>
        <x-main::input-textarea id="schema_description" name="schema[description]"
                          placeholder="{{__('leave it empty to read from meta description tag or excerpt of the page')}}"
                          class="block w-full mb-3">{{old('schema.description') ?? $schema['description'] ?? ''}}</x-main::input-textarea>
        <x-main::input-error :messages="$errors->get('schema.description')"/>
    </div>
    <div class="mb-3 grid gap-3 md:grid-cols-3">
        <div>
            <x-main::input-label value="{{__('author type')}}" for="schema_authorType"/>
            <x-main::input-select id="schema_authorType" name="schema[authorType]" class="block w-full mb-3">
                <option
                    value="Person" {{isset($schema['authorType']) && $schema['authorType'] =='Person' ? 'selected': ''}}>
                    {{__('person')}}
                </option>
                <option
                    value="Organization" {{isset($schema['authorType']) && $schema['authorType'] =='Organization' ? 'selected' : ''}}>
                    {{__('organization')}}
                </option>
            </x-main::input-select>
            <x-main::input-error :messages="$errors->get('schema.authorType')"/>
        </div>
        <div>
            <x-main::input-label value="{{__('author url')}}" for="schema_authorUrl"/>
            <x-main::input-text type="url" dir="ltr" id="schema_authorUrl" name="schema[authorUrl]"
                          value="{{old('schema.authorUrl') ?? $schema['authorUrl'] ?? ''}}"
                          class="block w-full mb-3"/>
            <x-main::input-error :messages="$errors->get('schema.authorUrl')"/>
        </div>
        <div>
            <x-main::input-label value="{{__('author name')}}" for="schema_authorName"/>
            <x-main::input-text id="schema_authorName" name="schema[authorName]"
                          value="{{old('schema.authorName') ?? $schema['authorName'] ?? ''}}"
                          class="block w-full mb-3"/>
            <x-main::input-error :messages="$errors->get('schema.authorName')"/>
        </div>
    </div>
    <div class="mb-3 grid gap-3 md:grid-cols-3">
        <div>
            <x-main::input-label value="{{__('publisher name')}}" for="schema_publisherName"/>
            <x-main::input-text id="schema_publisherName" name="schema[publisherName]"
                          value="{{old('schema.publisherName') ?? $schema['publisherName'] ?? ''}}"
                          class="block w-full mb-3"/>
            <x-main::input-error :messages="$errors->get('schema.publisherName')"/>
        </div>
        <div>
            <x-main::input-label value="{{__('publisher logo url')}}" for="schema_publisherLogo"/>
            <x-main::input-text dir="ltr" type="url" id="schema_publisherLogo" name="schema[publisherLogo]"
                          value="{{old('schema.publisherLogo') ?? $schema['publisherLogo'] ?? ''}}"
                          class="block w-full mb-3"/>
            <x-main::input-error :messages="$errors->get('schema.publisherLogo')"/>
        </div>
    </div>
    <div class="mb-3 grid gap-3 md:grid-cols-2">
        <div>
            <x-main::input-label value="{{__('image url')}}" for="schema_image"/>
            <x-main::input-text type="url" dir="ltr" id="schema_image" name="schema[image]"
                          value="{{old('schema.publisherLogo') ?? $schema['image'] ?? ''}}"
                          placeholder="{{__('leave it empty to read from featured image')}}"
                          class="block w-full mb-3"/>
            <x-main::input-error :messages="$errors->get('schema.image')"/>
        </div>
        <div>
            <img src="{{$schema['image'] ?? ''}}" height="400" width="400" id="image_preview" alt="">
        </div>
    </div>

</section>
