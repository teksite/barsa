@php
    if($seoData && $seoData->schema){
        $schema=$seoData->schema;
    }
@endphp
<section>
    <div class="mb-3 grid gap-3 md:grid-cols-2">
        <div>
            <x-main::input-label value="{{__('name')}}" for="schema_name"/>
            <x-main::input-text id="schema_name" name="schema[name]" class="block w-full mb-3"
                          value="{{old('schema.name') ?? $schema['name'] ?? $schema['title']  ?? ''}}"/>
            <x-main::input-error :messages="$errors->get('schema.name')"/>
        </div>
    </div>
    <div class="mb-3 ">
        <x-main::input-label value="{{__('schema description')}}" for="schema_description"/>
        <x-main::input-textarea id="schema_description" name="schema[description]"
                          class="block w-full mb-3">{{old('schema.description') ?? $schema['description'] ?? ''}}</x-main::input-textarea>
        <x-main::input-error :messages="$errors->get('schema.description')"/>
        <p class="text-xs text-gray-700 dark:text-gray-200 ">
        {{__('leave it empty to read from meta description')}}
        </p>
    </div>
    <div class="mb-3 grid gap-3 md:grid-cols-2">
        <div>
            <x-main::input-label value="{{__('image url')}}" for="schema_imageUrl"/>
            <x-main::input-text id="schema_imageUrl" name="schema[imageUrl]" dir="ltr" type="url"
                          value="{{old('schema.imageUrl') ?? $schema['imageUrl'] ?? ''}}"
                          class="block w-full mb-3"/>
            <x-main::input-error :messages="$errors->get('schema.imageUrl')"/>
            <p class="text-xs text-gray-700 dark:text-gray-200 ">
                {{__('leave it empty to read from featured image')}}
            </p>

        </div>
    </div>
    <div>
        <h4 class="text-gray-600 dark:text-gray-200 text-bold mb-3">{{__('id properties')}}</h4>
        <div class="mb-3 grid gap-3 md:grid-cols-2 lg:grid-cols-3">
            <div>
                <x-main::input-label value="{{__('sku')}}" for="sku"/>
                <x-main::input-text id="sku" name="schema[sku]"
                              value="{{old('schema.sku') ?? $schema['sku'] ?? ''}}"
                              class="block w-full mb-3"/>
                <x-main::input-error :messages="$errors->get('schema.sku')"/>
            </div>
            <div>
                <x-main::input-label value="{{__('gtin8')}}" for="gtin8"/>
                <x-main::input-text id="sku" name="schema[gtin8]"
                              value="{{old('schema.gtin8') ?? $schema['gtin8'] ?? ''}}"
                              class="block w-full mb-3"/>
                <x-main::input-error :messages="$errors->get('schema.gtin8')"/>
            </div>
            <div>
                <x-main::input-label value="{{__('gtin13')}}" for="gtin13"/>
                <x-main::input-text id="sku" name="schema[gtin13]"
                              value="{{old('schema.gtin13') ?? $schema['gtin13'] ?? ''}}"
                              class="block w-full mb-3"/>
                <x-main::input-error :messages="$errors->get('schema.gtin13')"/>
            </div>
            <div>
                <x-main::input-label value="{{__('gtin14')}}" for="gtin14"/>
                <x-main::input-text id="sku" name="schema[gtin14]"
                              value="{{old('schema.gtin14') ?? $schema['gtin14'] ?? ''}}"
                              class="block w-full mb-3"/>
                <x-main::input-error :messages="$errors->get('schema.gtin14')"/>
            </div>
            <div>
                <x-main::input-label value="{{__('mpn')}}" for="mpn"/>
                <x-main::input-text id="sku" name="schema[mpn]"
                              value="{{old('schema.mpn') ?? $schema['mpn'] ?? ''}}"
                              class="block w-full mb-3"/>
                <x-main::input-error :messages="$errors->get('schema.mpn')"/>
            </div>
        </div>
    </div>

</section>
