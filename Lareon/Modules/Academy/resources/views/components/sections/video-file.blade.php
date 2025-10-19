@props(['open'=>true ,'accordion'=>false ,'mp4'=>null ,'m3u8'=>null ,'file'=>null])

<div
    x-data="{ mp4: '{{$mp4}}'}" >
    <x-lareon::accordion.box :title="__('videos') .' & '.__('files')" :open="$open" :accordion="$accordion ?? false">
        <div class="grid md:grid-cols-2 gap-6">
            <div class="space-y-6">
                <div>
                    <x-lareon::input.label for="mp4" title="mp4"/>
                    <x-lareon::input.text
                        id="mp4"
                        class="video-input block w-full"
                        name="mp4"
                        x-model="mp4"
                        @input.debounce.500ms="$refs.videoPlayer.src = mp4"
                    />
                    <x-lareon::input.error :messages="$errors->get('mp4')" class="mt-2"/>
                </div>
                <div>
                    <x-lareon::input.label for="m3u8" title="m3u8"/>
                    <x-lareon::input.text id="m3u8" class="video-input block w-full" name="m3u8"
                                          :value="old('m3u8'  ,$m3u8)"/>
                    <x-lareon::input.error :messages="$errors->get('m3u8')" class="mt-2"/>
                </div>

                <div>
                    <x-lareon::input.label for="file" title="file"/>
                    <x-lareon::input.text id="file" class="video-input block w-full" name="file"
                                          :value="old('file' , $file) ?? ''"/>
                    <x-lareon::input.error :messages="$errors->get('file')" class="mt-2"/>
                </div>

                @if($file)
                    <div>
                        <a href="{{$file}}" target="_blank" class="text-sm font-bold">
                            {{ __('attached :title', ['title' => __('file')]) }}
                        </a>
                    </div>
                @endif
            </div>

            <div>
                <video
                    x-ref="videoPlayer"
                    :src="mp4"
                    class="video-preview w-full"
                    controls
                    preload="auto"
                    poster="/storage/admin/video-placeholder.jpg">
                </video>
            </div>
        </div>
    </x-lareon::accordion.box>

    <x-lareon::input.error :messages="$errors->get('order')" class="mt-2"/>
</div>
