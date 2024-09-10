<x-main::auth-layout>
                <div class="p-3 my-3">
                    <div class="flex items-center justify-center gap-3 mb-3">
                        <i class="tkicon tick-double fill-none stroke-white block text-center" size="50"
                           icon-class="mx-auto"></i>
                        <h2 class="text-center !text-white !mb-0">{{__('email verification')}}</h2>
                    </div>
                    <p class="text-gray-200">
                        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you did not receive the email, we will gladly send you another.') }}
                    </p>
                    <x-main::auth-session-status class="mb-4" :status="session('status')"/>
                    <div class="flex items-center justify-between gap-6">
                        <form method="POST" action="{{ route('verification.send') }}" class="formAction">
                            @csrf
                                <x-main::button-primary class="capitalize">
                                    {{ __('resend verification email') }}
                                </x-main::button-primary>
                        </form>

                        <a href="/"
                           class="text-gray-200 stroke-current hover:text-secondary-500 text-sm flex items-center gap-1">
                            <i class="tkicon home fill-none" size="20"></i>
                            {{__('back to home')}}
                        </a>
                    </div>

                </div>
</x-main::auth-layout>


