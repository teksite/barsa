@php($random = rand(100, 999))

<div>
    <div class="mb-6">
        <x-input.label for="post_name" :title="__('name')"/>
        <x-input.text id="post_name" class="block w-full" type="text" name="name" :value="old('name')" required autocomplete="name" placeholder="{{__('full name')}}"/>
        <x-input.error :messages="$errors->get('name')" class="mt-2"/>
    </div>
    <div class="mb-6">
            <x-input.label for="post_email" :title="__('email')"/>
            <x-input.text id="post_email" class="block w-full" type="email" name="email" :value="old('email')" required autocomplete="email" placeholder="example@barsasoft.com"/>
            <x-input.error :messages="$errors->get('name')" class="mt-2"/>

        </div>
    <div class="mb-6">
            <x-input.label for="post_phone" :title="__('phone')"/>
            <x-input.text id="post_phone" class="block w-full" type="tel" name="phone" :value="old('phone')" autocomplete="phone" placeholder="09xxxxxxxxx"/>
            <x-input.error :messages="$errors->get('phone')" class="mt-2"/>
        </div>
</div>
