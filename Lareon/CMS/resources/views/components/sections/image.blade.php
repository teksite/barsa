@props(['name'=>'featured_image' ,'title'=>null  ,'value'=>null,'type'=>'image', 'required'=>false ,'preview'=>true, 'size'=>null] )
@php
    $random=strtolower(\Illuminate\Support\Str::random(4)).rand(1000 ,9999);
    $idInput="single-input-$random";
    $stringifiedName=dotToArray($name);
    $requiredMark=$required ? ' <span class="text-red-600">*</spam> ' : '';
    $placeholder=match($type){
        'avatar'=>['src'=>'/storage/admin/avatar-default.jpg' ,'width'=>300 , 'height'=>300],
        default=>['src'=>'/storage/admin/image-placeholder.jpg' ,'width'=>600 , 'height'=>400]
    };
@endphp
<section class="mb-3 ">
    @if($title)
        <x-lareon::input.label for="{{$idInput}}" :title="$title . $requiredMark "/>
    @endif
    @if($preview)
        <div class="max-h-[400px] overflow-y-auto relative">
            @if($size)
                <span class="absolute top-0 end-0 text-zin-600 text-xs font-bold px-3 py-1 bg-zinc-950/50 text-white"
                     >
                   use :{{$size}}
                </span>
            @endif
            <img id="{{$idInput}}-prev" src="{{$value ?? $placeholder['src']}}" alt="{{$type}}" loading="lazy"
                 fetchpriority="low" decoding="async" width="{{$placeholder['width']}}"
                 height="{{$placeholder['height']}}" data-placheolder="{{$placeholder['src']}}"
                 class="w-full max-w-full" data-id="{{$idInput}}">
            <button data-for="{{$idInput}}" data-id="{{$idInput}}" id="{{$idInput}}-delete" type="button" class="text-red-600 font-bold text-xs top-1 start-3 absolute image-delete-btn">{{__('remove')}}</button>
        </div>
    @endif
    <x-lareon::input.text dir="ltr" type="text" :name="$name" id="{{$idInput}}"
                          placeholder="{{__('choose a photo')}}" class="input_image-single"
                          :value="$value ?? ''" :required="$required" data-id="{{$idInput}}"/>
    <x-lareon::button.solid color="violet" class="w-full block button_image-single" type="button" role="button"
                            id="{{$idInput}}-btn" data-id="{{$idInput}}" placeholder="{{__('choose a photo')}}"
                            :required="$required" data-for="{{$idInput}}">
        {{__('choose')}}
    </x-lareon::button.solid>

    <x-lareon::input.error :messages="$errors->get($stringifiedName)"/>
</section>

@once
    @push('footerScripts')
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                document.querySelectorAll('.button_image-single, .button_video-single').forEach(btn => {
                    btn.addEventListener('click', e => {
                        e.preventDefault();
                        const targetId = btn.getAttribute('data-for');
                        const type = btn.classList.contains('button_video-single') ? 'video' : 'image';
                        window.open('{{ route("fm.fm-button") }}', `fm-${targetId}`, 'width=1200,height=800');

                        // assign a dynamic setter for this input
                        window.fmSetLinkCurrent = function(url) {
                            const inputEl = document.getElementById(targetId);
                            const previewEl = document.getElementById(`${targetId}-prev`);
                            inputEl.value = url;
                            if (previewEl) previewEl.src = url;
                        };
                    });
                });

                document.querySelectorAll('.image-delete-btn, .video-delete-btn').forEach(btn => {
                    btn.addEventListener('dblclick', e => {
                        e.preventDefault();
                        const targetId = btn.getAttribute('data-for');
                        const inputEl = document.getElementById(targetId);
                        const previewEl = document.getElementById(`${targetId}-prev`);
                        if(inputEl) inputEl.value = '';
                        if(previewEl) previewEl.src = previewEl.getAttribute('data-placheolder');
                    });
                });

                document.querySelectorAll('.input_image-single, .input_video-single').forEach(inputEl => {
                    inputEl.addEventListener('input', () => {
                        const targetId = inputEl.getAttribute('data-id');
                        const previewEl = document.getElementById(`${targetId}-prev`);
                        if(previewEl) previewEl.src = inputEl.value || previewEl.getAttribute('data-placheolder');
                    });
                });
            });

            // این تابع توسط فایل منیجر صدا زده می شود
            function fmSetLink(url) {
                if(typeof window.fmSetLinkCurrent === 'function'){
                    window.fmSetLinkCurrent(url);
                }
            }


        </script>

    @endpush
@endonce
