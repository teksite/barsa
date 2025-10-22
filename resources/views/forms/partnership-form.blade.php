@php
    $random = rand(100, 999);
    $items=[
        'استفاده از زیر ساخت سیستم ساز',
        'توسعه مشترک محصول',
        'سایر',
    ]
@endphp
<div>
    <input type="hidden" class="hidden" readonly name="fromWhere" value="{{request()->get('tkn') ?? ''}}">
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2 mb-6">
        <div>
            <x-input.label for="company_{{$random}}" :title="__('company name')"/>
            <x-input.text id="company_{{$random}}" class="block w-full" type="text" name="company"
                          :value="old('company')" required autocomplete="organization"
                          placeholder="{{__('company name')}}"/>
            <x-input.error :messages="$errors->get('company')" class="mt-2"/>
        </div>
        <div>
            <x-input.label for="name_{{$random}}" :title="__('name and lastname')"/>
            <x-input.text id="name_{{$random}}" class="block w-full" type="text" name="name" :value="old('name')"
                          required autocomplete="name" placeholder="{{__('full name')}}"/>
            <x-input.error :messages="$errors->get('name')" class="mt-2"/>
        </div>

    </div>

    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2 mb-6">
        <div>
            <x-input.label for="phone_{{$random}}" :title="__('phone')"/>
            <x-input.text id="phone_{{$random}}" class="block w-full" type="text" name="phone" :value="old('phone')"
                          required autocomplete="tel" inputmode="tel" placeholder="09xxxxxxxxx"/>
            <x-input.error :messages="$errors->get('phone')" class="mt-2"/>
        </div>
        <div>
            <x-input.label for="telephone_{{$random}}" :title="__('telephone')"/>
            <x-input.text id="telephone_{{$random}}" class="block w-full" type="text" name="telephone" :value="old('telephone')"
                          required autocomplete="tel" inputmode="tel" placeholder="021XXXXXXXX"/>
            <x-input.error :messages="$errors->get('telephone')" class="mt-2"/>
        </div>

    </div>
    <div class="mb-6">
        <x-input.label for="email_{{$random}}" :title="__('email')"/>
        <x-input.text id="email_{{$random}}" class="block w-full" type="email" name="email" :value="old('email')"
                      required autocomplete="email" inputmode="email" placeholder="example@example.com"/>
        <x-input.error :messages="$errors->get('email')" class="mt-2"/>
    </div>
    <div class="mb-6">
        <x-input.label for="type_{{$random}}" :title="__('how to cooperate')"/>
        <x-input.select id="type_{{$random}}" class="block w-full"  name="type"  required>
            @foreach($items as $item)
                <option value="{{$item}}">{{$item}}</option>
            @endforeach
        </x-input.select>
        <x-input.error :messages="$errors->get('type')" class="mt-2"/>
    </div>
    <div class="mb-6">
        <x-input.label for="message_{{$random}}" :title="__('message')"/>
        <x-input.textarea id="message_{{$random}}" class="block w-full" type="message" name="message"
        >{{old('message')}}</x-input.textarea>
        <x-input.error :messages="$errors->get('message')" class="mt-2"/>
    </div>


</div>
