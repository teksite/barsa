@props(['title', 'name','value'=>[], 'placeholder'=>null, 'required'=>false ,'open'=>false ,'accordion'=>false] )
@php
$randomItem=rand(100,9999).\Illuminate\Support\Str::random(6).rand(100,9999);
$forms=\Lareon\Modules\Questionnaire\App\Models\Form::query()->select(['id','title'])->get();
@endphp
<x-lareon::accordion.box :title="__($title)" :open="$open" :accordion="$accordion">
    {{$placeholder?? ''}}
    <div>
        <div class="grid gap-3 md:grid-cols-2">

        <div class="w-full">
            <x-lareon::input.label :title="__('title')" for="static_title-{{$randomItem}}"/>
            <x-lareon::input.text  name="{{$name}}[title]" id="static_title-{{$randomItem}}}" class="block w-full" :value="$value['title'] ?? ''"/>
        </div>
            <div class="w-full">
                <x-lareon::input.label :title="__('form')" for="static_form_id-{{$randomItem}}"/>
                <x-lareon::input.select  name="{{$name}}[form_id]" id="static_form_id-{{$randomItem}}}" class="block w-full" >
                    <option value="">{{__('none')}}</option>
                    @foreach($forms as $form)
                        <option value="{{$form->id}}" {{($value['form_id'] ?? null) == $form->id ? 'selected':''}}>{{$form->title}}</option>
                    @endforeach
                </x-lareon::input.select>
            </div>

        </div>
        <div class="grid gap-3 md:grid-cols-2">
            <div class="w-full">
                <x-lareon::input.label :title="__('image')" for="static_image-{{$randomItem}}"/>
                <x-lareon::input.text  name="{{$name}}[image]" id="static_image-{{$randomItem}}}" class="block w-full" :value="$value['image'] ?? ''" dir="ltr"/>
            </div>
            <div class="w-full">
                <x-lareon::input.label :title="__('file url')" for="static_file_url-{{$randomItem}}"/>
                <x-lareon::input.text  name="{{$name}}[file_url]" id="static_file_url-{{$randomItem}}}" class="block w-full" :value="$value['file_url'] ?? ''" dir="ltr"/>
            </div>
        </div>
        <div>
            <x-lareon::input.label :title="__('content')" for="static_content-{{$randomItem}}"/>
            <x-lareon::input.textarea  name="{{$name}}[content]" id="static_content-{{$randomItem}}}" class="block w-full">{{$value['content'] ?? ''}}</x-lareon::input.textarea>
        </div>
    </div>
</x-lareon::accordion.box>

