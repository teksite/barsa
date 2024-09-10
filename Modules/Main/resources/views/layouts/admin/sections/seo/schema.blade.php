<section>
    <div class="mb-3">
        <input type="hidden" value="{{isset($instance) ? get_class($instance) : ''}}" id="instance">
        <input type="hidden" value="{{isset($instance) ? $instance->id : ''}}" id="instanceId">
        <x-main::input-label value="{{__('type')}}" for="seo_type"/>
        <x-main::input-select id="seo_type" name="schema[seo_type]" class="block w-full">
            @foreach(config('seoschema.pageType') as $type=>$specificType)
                <option  value="{{$type}}"
                    {{(isset($instance) && isset($instance->seo->seo_type) && $instance->seo->seo_type == $type) ? 'selected' : '' }}>
                    {{__($type)}}
                </option>
            @endforeach
        </x-main::input-select>
        <x-main::input-error :messages="$errors->get('schemaType.seo_type')"/>
    </div>
    <hr class="my-6  h-3 border-y border-slate-600">
    <div id="waitEl"></div>
    <div id="schemaDetails"></div>
</section>
