@props(['title'=>'video','name'=>'video','open'=>true ,'preview'=>false])
@php($random=rand(10 ,1000))
<x-main::accordion.editor :title="$title" :open="$open">
    @if($preview)
        <video src="{{$instance->$name ?? ''}}" class="video-preview mb-3 w-full" controls preload="auto" id="video-{{$random}}"></video>
    @endif
        <x-main::input.text id="{{$name}}" class="video-input block w-full"  name="{{$name}}" :value="old($name) ?? $instance->$name  ?? ''" data-for="video-{{$random}}"  dir="ltr"/>
        <x-main::input-error :messages="$errors->get($name)" class="mt-2"/>
</x-main::accordion.editor>

@push('footerScripts')
    <script>
        const videoInputs =document.querySelectorAll('.video-input');
        const videoPreviews =document.querySelectorAll('.video-preview');
        if(videoInputs.length && videoPreviews.length){
            videoInputs.forEach(inputVideo=>{
                inputVideo.addEventListener('change',()=>{
                    const idPrev=inputVideo.getAttribute('data-for');
                    const prevEl=document.querySelector(`#${idPrev}`)
                    if(prevEl){
                        prevEl.src=inputVideo.value
                    }
                })
            })


        }
    </script>
@endpush
