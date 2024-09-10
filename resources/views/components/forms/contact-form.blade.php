<x-form::layout id="1">
    <div class="grid gap-6 md:grid-cols-2">
        <div class="mb-6">
            <x-input.label for="name" :value="__('name')"/>
            <x-input.text id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autocomplete="name" placeholder="{{__('full name')}}"/>
            <x-input.error :messages="$errors->get('name')" class="mt-2"/>
        </div>
        <div class="mb-6">
            <x-input.label for="company" :value="__('company')"/>
            <x-input.text id="company" class="block mt-1 w-full" type="text" name="company" :value="old('company')" required autocomplete="organization" placeholder="{{__('company name')}}"/>
            <x-input.error :messages="$errors->get('company')" class="mt-2"/>
        </div>
    </div>

    <div class="grid gap-6 md:grid-cols-2">

        <div class="mb-6">
            <x-input.label for="email" :value="__('email')"/>
            <x-input.text id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="email" inputmode="email" placeholder="example@example.com"/>
            <x-input.error :messages="$errors->get('email')" class="mt-2"/>
        </div>

        <div class="mb-6">
            <x-input.label for="phone" :value="__('phone')"/>
            <x-input.text id="phone" class="block mt-1 w-full" type="tel" name="phone" :value="old('phone')" required autocomplete="tel" inputmode="tel" placeholder="021XXXXXXXX"/>
            <x-input.error :messages="$errors->get('phone')" class="mt-2"/>
        </div>
    </div>
    <div class="mb-6">
        <x-input.label for="department" :value="__('department')"/>
        <x-input.select id="department" class="block mt-1 w-full" name="department" required>
            <option value="administration">مدیریت</option>
            <option value="finance">مالی</option>
            <option value="sell">فروش</option>
            <option value="support">پشتیبانی</option>
        </x-input.select>
        <x-input.error :messages="$errors->get('subject')" class="mt-2"/>
    </div>

    <div class="mb-6">
        <x-input.label for="message" :value="__('message')"/>
        <x-input.textarea id="message" class="block mt-1 w-full" rows="6" max="512"
                          name="message" autocomplete="off" required placeholder="{{__('your message')}}">{{old('message')}}</x-input.textarea>
        <x-input.error :messages="$errors->get('message')" class="mt-2"/>
    </div>
</x-form::layout>
