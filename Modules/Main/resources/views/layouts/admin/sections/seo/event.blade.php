@php
    if($seoData && $seoData->schema){
        $schema=$seoData->schema;
    }
@endphp
<section>
    <input type="hidden" name="schema[seo_type]" value="Event" class="block w-full mb-3">
    <div class="mb-3">
        <x-main::input-label value="{{__('name')}}" for="schema_name"/>
        <x-main::input-text id="schema_name" name="schema[name]" class="block w-full mb-3"
                      placeholder="{{__('leave it empty to read from meta title tag or title of the page')}}"
                      value="{{old('schema.name') ?? $schema['name'] ?? ''}}"/>
        <x-main::input-error :messages="$errors->get('schema.name')"/>
    </div>
    <div class="mb-3">
        <x-main::input-label value="{{__('description')}}" for="schema_description"/>
        <x-main::input-textarea id="schema_description" name="schema[description]"
                          placeholder="{{__('leave it empty to read from meta description tag or description of the page')}}"
                          class="block w-full mb-3">{{old('schema.description') ?? $schema['description'] ?? ''}}</x-main::input-textarea>
        <x-main::input-error :messages="$errors->get('schema.description')"/>
    </div>
    <div class="mb-3">
        <x-main::input-label value="{{__('image')}}" for="schema_image"/>
        <x-main::input-text id="schema_image" name="schema[image]"
                      placeholder="{{__('leave it empty to read from featured image og the page')}}"
                      class="block w-full mb-3" value="{{old('schema.image') ?? $schema['image'] ?? ''}}"/>
        <x-main::input-error :messages="$errors->get('schema.image')"/>
    </div>
    <div class="grid md:grid-cols-2 gap-3 mb-3">
        <div class="">
            <x-main::input-label value="{{__('start date')}}" for="schema_start_date"/>
            <x-main::input-time id="schema_start_date" name="schema[start_date]"
                          class="block w-full mb-3"
                          value="{{old('schema.start_date') ?? $schema['start_date'] ?? ''}}"/>
            <x-main::input-error :messages="$errors->get('schema.start_date')"/>
        </div>
        <div class="">
            <x-main::input-label value="{{__('start time')}}" for="schema_start_time"/>
            <x-main::input-time id="schema_start_time" name="schema[start_time]" type="time"
                          class="block w-full mb-3"
                          value="{{old('schema.start_time') ?? $schema['start_time'] ?? ''}}"/>
            <x-main::input-error :messages="$errors->get('schema.start_time')"/>
        </div>
        <div class="">
            <x-main::input-label value="{{__('end date')}}" for="schema_end_date"/>
            <x-main::input-time id="schema_end_date" name="schema[end_date]"
                          class="block w-full mb-3" value="{{old('schema.end_date') ?? $schema['end_date'] ?? ''}}"/>
            <x-main::input-error :messages="$errors->get('schema.end_date')"/>
        </div>
        <div class="">
            <x-main::input-label value="{{__('end time')}}" for="schema_end_time"/>
            <x-main::input-time id="schema_end_time" name="schema[end_time]" type="time"
                          class="block w-full mb-3" value="{{old('schema.end_time') ?? $schema['end_time'] ?? ''}}"/>
            <x-main::input-error :messages="$errors->get('schema.end_time')"/>
        </div>
        <div class="">
            <x-main::input-label value="{{__('time zone')}}" for="schema_end_time"/>
            <x-main::input-text id="schema_time_zone" name="schema[time_zone]" list="timezones"
                          class="block w-full mb-3" value="{{old('schema.time_zone') ?? $schema['time_zone'] ?? ''}}"/>
            <datalist id="timezones">
                @foreach(config('seoschema.timeZone') as $area=>$time)
                    <option value="{{$time}}">
                        {{__($area)}}
                    </option>
                @endforeach
            </datalist>
            <x-main::input-error :messages="$errors->get('schema.time_zone')"/>
        </div>

    </div>
    <div class="grid md:grid-cols-2 gap-3 mb-3">
        <div class="">
            <x-main::input-label value="{{__('attendance mode')}}" for="schema_attendance"/>
            <x-main::input-select id="schema_attendance" name="schema[attendanceMode]" class="block w-full mb-3">
                @foreach(config('seoschema.attendanceMode') as $type=>$description)
                    <option
                        {{(isset($schema['attendanceMode']) && $schema['attendanceMode']==$description) ? 'selected': ''}}
                        value="{{$description}}">
                        {{__($type)}}
                    </option>
                @endforeach

            </x-main::input-select>
            <x-main::input-error :messages="$errors->get('schema.attendanceMode')"/>
        </div>
        <div class="">
            <x-main::input-label value="{{__('event status')}}" for="schema_eventStatus"/>
            <x-main::input-select id="schema_eventStatus" name="schema[eventStatus]" class="block w-full mb-3">
                @foreach(config('seoschema.eventStatus') as $type=>$description)
                    <option
                        {{(isset($schema['eventStatus']) && $schema['eventStatus']== $description ) ? 'selected': ''}}
                        value="{{$description}}">
                        {{__($type)}}
                    </option>
                @endforeach

            </x-main::input-select>
            <x-main::input-error :messages="$errors->get('schema.eventStatus')"/>
        </div>
    </div>
    <div class="grid md:grid-cols-2 gap-3 mb-3">
        <div class="">
            <x-main::input-label value="{{__('event type')}}" for="schema_eventPerformance"/>
            <x-main::input-select id="schema_eventPerformance" name="schema[eventPerformance]" class="block w-full mb-3">
                @foreach(config('seoschema.eventPerformance') as $type=>$description)
                    <option
                        {{(isset($schema['eventPerformance']) && $schema['eventPerformance']== $type ) ? 'selected': ''}}
                        value="{{$type}}">
                        {{__($description)}}
                    </option>
                @endforeach

            </x-main::input-select>
            <x-main::input-error :messages="$errors->get('schema.eventPerformance')"/>
        </div>
        <div class="">
            <x-main::input-label value="{{__('performer name')}}" for="schema_performer_name" />
            <x-main::input-text id="schema_performer_name" name="schema[performerName]" class="block w-full mb-3"
            :value="old('schema.performerName') ?? $schema['performerName'] ?? ''" />
            <x-main::input-error :messages="$errors->get('schema.performerName')"/>
        </div>
    </div>
</section>
