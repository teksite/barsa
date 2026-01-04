@props(['name' ,'title' , 'placeholder'=>null, 'required'=>false , 'type'=>'text' ,'open'=>false ,'accordion'=>true] )
@php
    $random='textarea__'.strtolower(\Illuminate\Support\Str::random(4)).rand(1000 ,9999);
    $stringifiedName=dotToArray($name);
    $requiredMark=$required ? ' <span class="text-red-600">*</spam> ' : '';
@endphp
<x-lareon::accordion.box :title="__($title)" :open="$open" :accordion="$accordion">
    <x-lareon::input.textarea :name="$name" id="{{$random}}" placeholder="{{$placeholder}}" data-editor="{{$random}}" :required="$required" {{$attributes}}>{{$slot ?? ''}}</x-lareon::input.textarea>
    <x-lareon::input.error :messages="$errors->get($stringifiedName)"/>
</x-lareon::accordion.box>
@push('footerScripts')
    {{--    <script src="https://cdn.tiny.cloud/1/ftzj6b6jbhal2t132rzhabepqa4f4x4b5h1vuchm7iouw861/tinymce/8/tinymce.min.js" referrerpolicy="origin" crossorigin="anonymous"></script>--}}
    {{--    <script>--}}
    {{--        tinymce.init({--}}
    {{--            selector: 'textarea[data-editor]',--}}
    {{--            plugins: [--}}
    {{--                'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',--}}
    {{--                'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',--}}
    {{--                'insertdatetime', 'media', 'table', 'help', 'wordcount',--}}
    {{--            ],--}}

    {{--            toolbar: "undo redo | accordion accordionremove | blocks | bold italic underline strikethrough | align numlist bullist | link image | table media | forecolor  removeformat  | code  | ltr rtl",--}}
    {{--            relative_urls: false,--}}
    {{--            remove_script_host: true,--}}
    {{--            convert_urls: false,--}}
    {{--            file_picker_callback (callback, value, meta) {--}}
    {{--                let x = window.innerWidth || document.documentElement.clientWidth || document.getElementsByTagName('body')[0].clientWidth--}}
    {{--                let y = window.innerHeight|| document.documentElement.clientHeight|| document.getElementsByTagName('body')[0].clientHeight--}}

    {{--                tinymce.activeEditor.windowManager.openUrl({--}}
    {{--                    url : '/file-manager/tinymce5',--}}
    {{--                    title : 'lareon File manager',--}}
    {{--                    width : x * 0.8,--}}
    {{--                    height : y * 0.8,--}}
    {{--                    onMessage: (api, message) => {--}}
    {{--                        callback(message.content, { text: message.text })--}}
    {{--                    }--}}
    {{--                })--}}
    {{--            }--}}
    {{--        });--}}
    {{--   </script>--}}

@endpush
