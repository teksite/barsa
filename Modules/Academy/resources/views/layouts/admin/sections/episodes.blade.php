@props(['open'=>true])
@php
    if(isset($instance)){
        $relativesEpisodes=$instance?->relatedEpisodes  ?? collect([]);
    }
@endphp
<x-main::accordion-editor :title="__('related episodes')" :open="$open">
    <div class="my-3">
        <x-main::input-select id="relative_episodes" :multiple="true" class="block mt-1 w-full"
                              name="relative_episodes[]">
            @isset($relativesEpisodes)
                @foreach($relativesEpisodes as $related)
                    <option value="{{$related->id}}" selected>{{$related->title}}</option>
                @endforeach
            @endisset
        </x-main::input-select>
        <x-main::input-error :messages="$errors->get('relative_episodes')" class="mt-2"/>
    </div>
</x-main::accordion-editor>

