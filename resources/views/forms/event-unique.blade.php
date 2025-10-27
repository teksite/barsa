<div class="grid gap-6 md:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2 mb-6">
    <div>
        <x-input.label for="name" :title="__('name')"/>
        <x-input.text id="name" class="block w-full" type="text" name="name" :value="old('name')" required
                      autocomplete="name" placeholder="نام خود را وارد کنید"/>
        <x-input.error :messages="$errors->get('name')" class="mt-2"/>

    </div>

    <div>
        <x-input.label for="lastname" :title="__('lastname')"/>
        <x-input.text id="lastname" class="block w-full" type="text" name="lastname" :value="old('lastname')"
                      required autocomplete="lastname" inputmode="tel" placeholder="نام خانوادگی خود را وار کنید"/>
        <x-input.error :messages="$errors->get('lastname')" class="mt-2"/>
    </div>

</div>
<div class="grid gap-6 md:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2 mb-6">
    <div>
        <x-input.label for="cellphone" :title="__('cellphone')"/>
        <x-input.text id="cellphone" class="block w-full" type="text" name="cellphone" :value="old('cellphone')"
                      required autocomplete="tel" inputmode="tel" placeholder="09XXXXXXXXX"/>
        <x-input.error :messages="$errors->get('cellphone')" class="mt-2"/>
    </div>
    <div>
        <x-input.label for="email" :title="__('email')"/>
        <x-input.text id="email" class="block w-full" type="email" name="email" :value="old('email')" required
                      autocomplete="email" inputmode="email" placeholder="example@example.com"/>
        <x-input.error :messages="$errors->get('email')" class="mt-2"/>
    </div>
</div>

<div class="grid gap-6 md:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2 mb-6">
    <div>
        <x-input.label for="company" :title="__('company name')"/>
        <x-input.text id="company" class="block w-full" type="text" name="company" :value="old('company')" required
                      autocomplete="organization" placeholder="{{__('company name')}}"/>
        <x-input.error :messages="$errors->get('company')" class="mt-2"/>
    </div>
    <div>
        <x-input.label for="position" :title="__('organizational position')"/>
        <x-input.text id="position" class="block w-full" type="text" name="position" :value="old('position')"
                      placeholder="{{__('organizational position')}}"/>
        <x-input.error :messages="$errors->get('position')" class="mt-2"/>
    </div>
</div>
<div class="mb-6">
    <div>
        <x-input.label for="innovation_code" :title="__('innovation code')"/>
        <x-input.text id="innovation_code" class="block w-full" type="text" name="innovation_code" />
        <x-input.error :messages="$errors->get('innovation_code')" class="mt-2"/>
    </div>
</div>

