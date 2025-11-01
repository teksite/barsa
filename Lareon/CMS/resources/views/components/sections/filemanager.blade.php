@props([
    'type'=>'image',
    'name' => 'featured_image',
    'title' => null,
    'value' => null,
    'required' => false,
    'size' => null,
    'preview'=>true
])
@php
    $random = strtolower(\Illuminate\Support\Str::random(4)) . rand(1000, 9999);
    $idInput = "filemanager-input-$random";
    $stringifiedName = dotToArray($name);
    $requiredMark = $required ? ' <span class="text-red-600">*</span>' : '';
    $placeholder=match($type){
        'video'=>['src'=>'/storage/admin/video-placeholder.jpg' ,'width'=>300 , 'height'=>300],
        'avatar'=>['src'=>'/storage/admin/avatar-default.jpg' ,'width'=>300 , 'height'=>300],
        default=>['src'=>'/storage/admin/image-placeholder.jpg' ,'width'=>600 , 'height'=>400]
    };
@endphp
<section class="mb-3 ">
    @if($title)
        <x-lareon::input.label for="{{$idInput}}" :title="$title . $requiredMark "/>
    @endif

    @if(in_array($type ,['image' ,'video']) && $preview)
            @if($type === 'image')
                <div class="max-h-[400px] overflow-y-auto relative">
                    @if($size)
                         <span class="absolute top-0 end-0 text-zin-600 text-xs font-bold px-3 py-1 bg-zinc-950/50 text-white">
                           use :{{$size}}
                         </span>
                    @endif
                    <img id="{{$idInput}}-prev" src="{{$value ?? $placeholder['src']}}" alt="{{$type}}" loading="lazy"  fetchpriority="low" decoding="async" width="{{$placeholder['width']}}"  height="{{$placeholder['height']}}" data-placheolder="{{$placeholder['src']}}"  class="w-full max-w-full" data-id="{{$idInput}}">
                    <button data-for="{{$idInput}}" data-id="{{$idInput}}" id="{{$idInput}}-delete" type="button" class="text-red-600 font-bold text-xs top-1 start-3 absolute image-delete-btn">{{__('remove')}}</button>
                </div>
            @else
                <div class="max-h-[400px] overflow-y-auto relative">
                    @if($size)
                        <span class="absolute top-0 end-0 text-zin-600 text-xs font-bold px-3 py-1 bg-zinc-950/50 text-white">
                             use :{{$size}}
                        </span>
                    @endif
                    <video id="{{$idInput}}-prev" src="{{$value ?? ''}}" poster='/storage/admin/video-placeholder.jpg' width="600" height="400" data-placheolder='/storage/admin/video-placeholder.jpg' class="w-full max-w-full" data-id="{{$idInput}}" controls></video>
                    <button data-for="{{$idInput}}" data-id="{{$idInput}}" id="{{$idInput}}-delete" type="button"  class="text-red-600 font-bold text-xs top-1 start-3 absolute video-delete-btn">{{__('remove')}}</button>
                </div>
            @endif
                <x-lareon::input.text dir="ltr" type="text" :name="$name" id="{{$idInput}}"
                                      placeholder="{{__('choose a photo')}}" class="input_single_media_{{$random}}"
                                      :value="$value ?? ''" :required="$required" data-id="{{$idInput}}"/>
                <x-lareon::button.solid color="violet" class="w-full block button_single_media_{{$random}}" type="button" role="button"
                                        id="{{$idInput}}-btn" data-id="{{$idInput}}" placeholder="{{__('choose')}}"
                                        :required="$required" data-for="{{$idInput}}">
                    {{__('choose')}}
                </x-lareon::button.solid>
    @endif
    @if($type==='gallery')
            <div dir="ltr" class="max-h-[350px] h-[350px] border border-zinc-600 rounded-lg p-3 overflow-auto gallery_box flex flex-wrap gap-2" id="{{ $idInput }}-box">
                @foreach($value ?? [] as $index => $item)
                    <div class="relative gallery_item w-[100px] h-[75px]">
                        <img src="{{ $item }}" alt="item-{{ $index }}" class="w-full h-full object-cover rounded" decoding="async" loading="lazy" fetchpriority="low">
                        <input type="hidden" name="{{ $name }}" value="{{ $item }}">
                        <button type="button" class="delete-gallery-item absolute top-1 end-0 text-red-600 font-bold text-xs">
                            {{ __('delete') }}
                        </button>
                    </div>
                @endforeach
            </div>
            <x-lareon::button.solid
                color="violet"
                class="w-full block button_image-gallery"
                type="button"
                data-target="{{ $idInput }}-box"
                data-name="{{ $name }}"
                :required="$required"
            >
                {{ __('choose') }}
            </x-lareon::button.solid>
    @endif

</section>
