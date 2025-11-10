@props(['name' ,'title' , 'placeholder'=>null, 'required'=>false , 'type'=>'text' ,'open'=>false ,'accordion'=>true] )
@php
    $random='textarea__'.strtolower(\Illuminate\Support\Str::random(4)).rand(1000 ,9999);
    $stringifiedName=dotToArray($name);
    $requiredMark=$required ? ' <span class="text-red-600">*</spam> ' : '';
@endphp
<x-lareon::accordion.box :title="__($title)" :open="$open" :accordion="$accordion">
    <x-lareon::input.textarea :name="$name" id="{{$random}}" placeholder="{{$placeholder}}" data-editor="{{$random}}" :required="$required" {{$attributes}}>{{$slot ?? ''}}</x-lareon::input.textarea>
    <x-lareon::input.error :messages="$errors->get($stringifiedName)"/>
{{--
    <script src="https://cdn.tiny.cloud/1/ftzj6b6jbhal2t132rzhabepqa4f4x4b5h1vuchm7iouw861/tinymce/8/tinymce.min.js" referrerpolicy="origin" crossorigin="anonymous"></script>
    <script>
        tinymce.init({
            selector: 'textarea[data-editor={{$random}}]',
            plugins: 'code table lists',
            toolbar: 'undo redo | blocks | bold italic | alignleft aligncenter alignright | indent outdent | bullist numlist | code | table'
        });
   </script>
   --}}
</x-lareon::accordion.box>
