<x-main::auth-layout>
    <div class="p-3">
        <div class="flex items-center justify-center gap-3 mb-6">
            <i class="tkicon unlock fill-none stroke-gray-50 block text-center" size="50" icon-class="mx-auto"></i>
            <h2 class="text-center text-gray-50 mb-0">{{__('two factor authentication')}}</h2>
        </div>

        <div class="slider">
            <div class="slide {{$errors->has('code') ? 'active-slide' : ''}}" id="0">
                @include('main::pages.auth.twofactor.two-factor-code')
            </div>
            <div class="slide {{$errors->has('recovery_code') ? 'active-slide' : ''}}" id="1">
                @include('main::pages.auth.twofactor.two-factor-recovery-code')

            </div>
            <div class="slide {{$errors->has('sent_code') ? 'active-slide' : ''}}" id="2">
                @include('main::pages.auth.twofactor.two-factor-send-code')
            </div>
        </div>
    </div>
        <div class="dots-container">
            <hr class="my-3">
            <p class="text-sm font-bold text-white">{{__('other ways')}}</p>
            <div class="flex justify-between items-center">
                <button type="button" title="{{__('using TOTP')}}"
                        class="dot text-sm text-gray-50 dark:text-slate-200 px-3 py-1" data-slide="0">
                    {{__('using TOTP')}}
                </button>
                <button type="button" title="{{__('using recovery code')}}"
                        class="dot text-sm text-gray-50 dark:text-slate-200 px-3 py-1" data-slide="1">
                    {{__('using recovery code')}}
                </button>
                <button type="button"
                        title="{{__('sending code')}}"
                        class="dot text-sm text-gray-50 dark:text-slate-200 px-3 py-1" data-slide="2">
                    {{__('using on time code')}}
                </button>
            </div>
        </div>
        <hr>
        <div class="flex justify-between items-center gap-3 mt-3 px-3">
            <div class="w-full">
                <x-main::errors-list />
            </div>
            <div>
                <a href="/"
                   class="text-gray-50 dark:text-gray-200 stroke-gray-50 dark:stroke-gray-200 text-sm flex items-center gap-1">
                    <i class="tkicon home fill-none" size="20"></i>
                    {{__('back to home')}}
                </a>
            </div>
        </div>
</x-main::auth-layout>
