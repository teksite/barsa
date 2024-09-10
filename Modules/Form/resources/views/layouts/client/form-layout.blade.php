<form action="{{route('form.store')}}" method="POST" class="tkform ajaxForm">
    <input type="hidden" name="form_id" value="{{$id}}"/>
    @csrf
    {{$slot ?? ''}}
    @if(Module::isAvailable('Captcha'))
        <div class="mb-3 flex items-center gap-6">
            <x-input.label class="min-w-fit" :value="__('captcha code')" for="captcha-code"/>
            <div class="mb-3 w-full">
                <x-captcha::recaptcha/>
            </div>
        </div>
    @endif
    <input type="hidden" name="url" value="{{request()->fullUrl()}}">
    <input type="hidden" name="formpot">
    <div class="flex justify-start mt-3">
        <x-buttons.primary roles="submit" type="submit" title="{{__('submit')}}">
            {{__('submit')}}
            </x-buttons.primary>
        </div>
    <div class="mt-6 response"></div>
</form>
