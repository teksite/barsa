<div>
    <div class="mb-6">
        <x-input.label for="name" :value="__('name and lastname')"/>
        <x-input.text id="name" class="block w-full" type="text" name="name" :value="old('name')" required autocomplete="name" placeholder="{{__('full name')}}"/>
        <x-input.error :messages="$errors->get('name')" class="mt-2"/>
    </div>
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2 mb-6">
        <div>
            <x-input.label for="phone" :value="__('phone')"/>
            <x-input.text id="phone" class="block w-full" type="text" name="phone" :value="old('phone')" required autocomplete="tel" inputmode="tel" placeholder="09xxxxxxxxx"/>
            <x-input.error :messages="$errors->get('phone')" class="mt-2"/>
        </div>
        <div>
            <x-input.label for="email" :value="__('email')"/>
            <x-input.text id="email" class="block w-full" type="email" name="email" :value="old('email')" required autocomplete="email" inputmode="email" placeholder="example@example.com"/>
            <x-input.error :messages="$errors->get('email')" class="mt-2"/>
        </div>
    </div>
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2 mb-6">
        <div>
            <x-input.label for="field" :value="__('university field')"/>
            <x-input.text id="field" class="block w-full" type="text" name="course" :value="old('field')" required  placeholder="رشته دانشگاهی خود را وارد کنید"/>
            <x-input.error :messages="$errors->get('field')" class="mt-2"/>
        </div>
        <div>
            <x-input.label for="degree" :value="__('degree')"/>
            <x-input.select id="degree" class="block w-full"  name="degree" required>
                <option value="کارشناسی">کارشناسی</option>
                <option value="کارشناسی ارشد">کارشناسی ارشد</option>
            </x-input.select>
            <x-input.error :messages="$errors->get('degree')" class="mt-2"/>
        </div>
    </div>
    <div class="mb-6">
        <x-input.label for="term" :value="__('term')" />
        <x-input.text id="term" class="block w-full" type="number" min="1" step="1" max="10" name="term" :value="old('term') ?? 1" required  placeholder="{{__('term')}}"/>
        <x-input.error :messages="$errors->get('term')" class="mt-2"/>
    </div>
    <div class=" mb-6">
        <x-input.label for="military_service" :value="__('military service situation')"/>
        <x-input.select id="military_service" class="block w-full"  name="military" required>
            <option value="مشمول">مشمول</option>
            <option value="معاف دائم">معاف دائم</option>
            <option value="معافیت تحصیلی">معافیت تحصیلی</option>
            <option value="اتمام">اتمام</option>
        </x-input.select>
        <x-input.error :messages="$errors->get('military')" class="mt-2"/>
    </div>
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2 mb-6">
        <div>
            <x-input.label for="city" :value="__('city')"/>
            <x-input.text id="city" class="block w-full" type="text" name="city" :value="old('city')" required  placeholder="تهران"/>
            <x-input.error :messages="$errors->get('city')" class="mt-2"/>
        </div>
        <div>
            <x-input.label for="region" :value="__('region')"/>
            <x-input.text id="region" class="block w-full" type="text" name="region" :value="old('region')" required  placeholder="منطقه3 یا شیخ بهائی"/>
            <x-input.error :messages="$errors->get('region')" class="mt-2"/>
        </div>
    </div>

    <div class="mb-6">
        <x-input.label for="message" :value="__('work experiences')"/>
        <x-input.textarea id="message" class="block w-full" type="text" name="experience" placeholder="مثال:برسا نوین رای 2 سال کارشناس منابع انسانی">{{old('experience')}}</x-input.textarea>
        <x-input.error :messages="$errors->get('experience')" class="mt-2"/>
    </div>
{{--    <div class="mb-6">--}}
{{--        <div class="w-full max-w-md">--}}
{{--            <span class="h5">--}}
{{--                رزومه (اختیاری)--}}
{{--            </span>--}}
{{--            <span class="text-xs text-blue-600 block my-3">فقط فرمت PDF با حجم کمتر 3MB قابل قبول است.</span>--}}
{{--            <x-input.file-drag accept="application/pdf" name="file" data-id="send-cv"/>--}}
{{--            <x-input.error :messages="$errors->get('file')" class="mt-2"/>--}}
{{--        </div>--}}
{{--    </div>--}}

</div>


