@php($random = rand(100, 999))

<div>
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2 mb-6">
        <div>
            <x-input.label for="name_demo" :title="__('name and lastname')"/>
            <x-input.text id="name_demo" class="block w-full" type="text" name="name" :value="old('name')" required autocomplete="name" placeholder="{{__('full name')}}"/>
            <x-input.error :messages="$errors->get('name')" class="mt-2"/>

        </div>
        <div>
            <x-input.label for="company_demo" :title="__('company name')"/>
            <x-input.text id="company_demo" class="block w-full" type="text" name="company" :value="old('company')" autocomplete="organization" placeholder="{{__('company name')}}"/>
            <x-input.error :messages="$errors->get('company')" class="mt-2"/>
        </div>
    </div>

    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2 mb-6">
        <div>
            <x-input.label for="email_demo" :title="__('email')"/>
            <x-input.text id="email_demo" class="block w-full" type="email" name="email" :value="old('email')" autocomplete="email" inputmode="email" placeholder="example@example.com"/>
            <x-input.error :messages="$errors->get('email')" class="mt-2"/>

        </div>
        <div>
            <x-input.label for="phone_demo" :title="__('phone')"/>
            <x-input.text id="phone_demo" class="block w-full" type="text" name="phone" :value="old('phone')" required autocomplete="tel" inputmode="tel" placeholder="021XXXXXXXX"/>
            <x-input.error :messages="$errors->get('phone')" class="mt-2"/>
        </div>
    </div>
</div>
