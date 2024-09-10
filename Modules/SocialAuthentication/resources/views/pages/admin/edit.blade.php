<x-main::admin-layout>
    @php($details=json_decode($data->value , true))
    @section('title' , __(':title list',['title'=>__('social authentication')]))
    @section('header-description' , __("in this window you can see all :title", ['title'=>__('roles')]))

    @section('hero-start')
        @foreach(\Modules\SocialAuthentication\Enum\SocialTypes::cases() as $item)
            <a href="?type={{$item->value}}"
               class="{{request()->get('type') ==$item->value ? 'text-blue-400': 'underline underline-offset-8 text-blue-600 '}}">
                {{__($item->value)}}
            </a>
        @endforeach
    @endsection
    @section('hero-end')

    @endsection
    <x-main::box class="mb-6">
            @if(request()->get('type'))
                <hr class="my-3">
                <div>
                    <form method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="type" value="{{request()->type.'_authentication'}}">
                        <div class="grid  md:grid-cols-2 gap-5 items-center">
                            <div>
                                <input hidden name="type" value="{{request()->type}}">
                                <div class="mb-3">
                                    <x-main::input-label for="client_id" value="client id"/>
                                    <x-main::input-text id="client_id" class="block mt-1 w-full" type="text" dir="ltr"
                                                  name="client_id" :value="old('client_id') ?? $details['client_id'] ?? ''"/>
                                    <x-main::input-error :messages="$errors->get('client_id')" class="mt-2"/>
                                </div>
                                <div class="mb-3">
                                    <x-main::input-label for="client_secret_key" value="client secret key"/>
                                    <x-main::input-text id="client_secret_key" class="block mt-1 w-full" type="text" dir="ltr"
                                                  name="client_secret_key"  :value="old('client_secret_key') ?? $details['client_secret_key'] ?? '' "/>

                                    <x-main::input-error :messages="$errors->get('client_secret_key')" class="mt-2"/>
                                </div>
                                <div class="mb-3">
                                    <x-main::input-label for="callback_url" value="callback URL"/>
                                    <x-main::input-text id="callback_url" class="block mt-1 w-full" type="text" dir="ltr"
                                                  :disabled="true"
                                                  :value="old('callback_url') ?? $data['clientCallbackUrl'] ?? '' "/>
                                </div>

                                <div class="mb-3 ">
                                    <div class="flex gap-6 items-center justify-start">
                                        <div class="flex justify-start gap-1 items-start">
                                            <x-main::input-label for="enable" value="{{__('activate')}}"/>
                                            <x-main::input-radio id="enable" class="block mt-1 accent-green-800" name="stance"
                                                           value="on"  :checked="$data->stance == 'on'" />
                                        </div>
                                        <div class="flex justify-start gap-1 items-start">
                                            <x-main::input-label for="disabled" value="{{__('deactivate')}}"/>
                                            <x-main::input-radio id="disabled" class="block mt-1 accent-green-800" name="stance"
                                                           value="off" :checked="$data->stance != 'on'" />
                                        </div>
                                    </div>
                                    <x-main::input-error :messages="$errors->get('stance')" class="mt-2"/>

                                </div>
                                <div class="mb-3 flex justify-end items-center">
                                    <x-main::button-primary>
                                        {{__('update')}}
                                    </x-main::button-primary>
                                </div>

                            </div>

                        </div>


                    </form>
                </div>
            @endif
    </x-main::box>
     <x-main::box>
            <h2 class="text-center">{{__('how to use')}}</h2>
            <hr class="mb-3">
            <p class="mb-3 text-gray-700 dark:text-gray-200">
                {{__('to use this plugin, add below code to your login or registration form.')}}
            </p>
            <code class="bg-gray-50 block dark:bg-slate-700 text-gray-700 dark:text-gray-200" dir="ltr">
                <span><</span><span>x-socialauthentication::social-auth </span><span>/></span>
            </code>

    </x-main::box>
</x-main::admin-layout>
