@props(['open'=>true ])
@php($random=rand(10,9999))
<x-main::accordion.single :title="__('video') .' - '. __('file')" :open="$open">
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2">
        <div>
            <div class="mb-6">
                <x-main::input.label for="mp4" value="mp4"/>
                <x-main::input.text id="mp4" class="video-input block w-full"  name="mp4" :value="old('mp4') ?? $instance->mp4  ?? ''" data-for="video-{{$random}}"/>
                <x-main::input.error :messages="$errors->get('mp4')" class="mt-2"/>
            </div>
            <div class="mb-6">
                <x-main::input.label for="m3u8" value="m3u8"/>
                <x-main::input.text id="m3u8" class="block w-full"  name="m3u8" :value="old('m3u8') ?? $instance->m3u8  ?? ''" />
                <x-main::input.error :messages="$errors->get('m3u8')" class="mt-2"/>
            </div>
            <div class="mb-6">
                <x-main::input.label for="file" :value="__('file')"/>
                <x-main::input.text id="file" class="block w-full"  name="file" :value="old('file') ?? $instance->file  ?? ''" />
                <x-main::input.error :messages="$errors->get('file')" class="mt-2"/>
            </div>
        </div>
        <div>
            <video src="{{$instance->mp4 ?? ''}}" class="video-preview mb-3 w-full" controls preload="auto" id="video-{{$random}}"></video>
        </div>
    </div>


</x-main::accordion.single>
