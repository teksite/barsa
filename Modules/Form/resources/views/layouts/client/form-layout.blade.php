@php
    $form = \Modules\Form\Models\Form::find($id);
    $uuid =uuid_create().rand(10,100);
    $ajaxMode=config('sitesetting.form_ajax' ,true) ?? true;

   $dynamicParamValue = request()->route()->parameterNames();
    if($dynamicParamValue){
        $instance = request()->route($dynamicParamValue[0]);
        if ($instance){
            $instanceId=$instance->id;
            $instanceTitle=$instance->title ?? $instance->name ?? __('home page');
        }
    }
@endphp
@if($form)
    <div class="form-box">
        <form id="{{$uuid}}" action="{{route('forms.submit')}}" class="form {{$classes}} {{$ajaxMode ? 'collect-data-form' :''}}" method="POST" {{$attributes->has('data-for') ?'data-for='.$attributes->get('data-for') :''}} {{$form->has_file ?"enctype=multipart/form-data" :''}}>
            @csrf
            <input type="hidden" readonly value="{{$id}}" name="form_id">
            <input type="hidden" class="input hidden" name="formpot">
            <input type="hidden" class="hidden" name="url" value="{{url()->current()}}" readonly>
            <input type="hidden" class="input hidden" name="title" value="{{$instanceTitle ?? __('home page') }}">

            @if($form->template)
                <div>
                    @include("forms.$form->template")
                </div>
            @else
                <div>
                    {!! $form->body !!}
                </div>
            @endif
            <div class="mb-3 flex items-center gap-1">
                <x-main::input.label class="min-w-fit !mb-0" :value="__('captcha code')" for="captcha-code"/>
                <x-captcha::load/>
            </div>

            @if ($errors->any())
                <hr class="my-3">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li class="text-red-700 font-bold text-sm">{{ $error }}</li>
                    @endforeach
                </ul>
                <hr class="my-3">
            @endif
            {!! $slot ?? '' !!}
            <div class="mt-6 flex justify-end">
                <button class="primary-solid" type="submit" role="button">
                    {{__('submit')}}
                </button>
            </div>

        </form>
    </div>
@endif
