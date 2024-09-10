@props(['submit'=>"true" ,'id'])
<form action="{{route('form.store')}}" method="POST" class="tkform">
    <input type="hidden" name="form_id" value="1"/>
    @csrf
    {{$slot ?? ''}}
    <div class="mb-3 flex items-center gap-6">
        <x-main::input-label class="min-w-fit" :value="__('captcha code')" />
{{--        @if(Module::isAvailable('Captcha'))--}}
{{--            <div class="mb-3 w-full">--}}
{{--                <x-captcha::captcha/>--}}
{{--            </div>--}}
{{--        @endif--}}

    </div>
    <input name="phone" value="09126037279">
    <input name="email" value="sina.zangibad@gmail.com">
    <input name="age" value="34">
    @if($submit =="true")
        <div class="flex justify-start mt-3">
            <x-main::button-primary roles="submit" type="submit" title="{{__('submit')}}">
                {{__('submit')}}
            </x-main::button-primary>
        </div>
    @endif
    <div class="mt-6 response"></div>
</form>
@push('footerScripts')
    @vite(['Modules/Form/resources/assets/js/client.js'])
@endpush
