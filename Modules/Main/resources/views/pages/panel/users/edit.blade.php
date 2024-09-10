<x-main::panel-editor-layout>
    @section('title',__('profile'))
    @section('hero-start')
        <h2>
            {{__('profile')}}
        </h2>
    @endsection
    @section('hero-end')
        @include('main::layouts.panel.partials.user-menu')
    @endsection

    @section('main')
        <form method="POST" action="{{route('panel.users.update')}}">
            @csrf  @method('PATCH')
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
                <x-main::box class="lg:col-span-2">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg">{{__('profile information')}}</h2>
                        <div class="flex justify-end items-center gap-3">
                             <span class="text-xs cursor-default p mb-0">
                                   {{__('roles')}}:
                            </span>
                            <span class="text-xs cursor-default	p mb-0" title="{{__('roles')}}">
                                {{$user->roles->pluck('title')->implode(',')}}
                            </span>
                        </div>
                    </div>
                    <hr class="my-3">
                    <div class="my-3">
                        <x-main::input-label for="name" value="{{__('full name')}}/{{__('company name')}}"/>
                        <x-main::input-text class="block mt-1 w-full" id="name" type="text" name="name"
                                            :value="old('name') ?? $user->name"/>
                        <x-main::input-error :messages="$errors->get('name')" class="mt-2"/>
                    </div>
                    <div class="my-3">
                        <x-main::input-label for="phone" value="{{__('phone number')}}"/>
                        <x-main::input-text class="block mt-1 w-full bg-gray-50" id="phone" type="tel"
                                            :disabled="true" :value="$user->phone"/>

                    </div>

                    <div class="my-3">
                        <x-main::input-label for="username" value="{{__('username')}}"/>
                        <x-main::input-text class="block mt-1 w-full bg-gray-50" id="username" :disabled="true"
                                            type="text" :value="$user->username"/>
                    </div>

                    <div class="my-3">
                        <x-main::input-label for="email" value="{{__('email')}}"/>
                        <x-main::input-text class="block mt-1 w-full bg-gray-50" id="email" type="email"
                                            :disabled="true" :value="$user->email"/>
                    </div>

                </x-main::box>
                <x-main::box class="flex flex-col items-center">
                    <img src="{{asset($user->avatar ??'/admin/images/no-profile.jpg')}}" alt="{{$user->name}}"
                         title="{{$user->name}}" width="290" height="290" id="profileAvatarPreview"
                         class="border border-slate-200 rounded-lg p-1 mx-auto">
                    <input type="file" id="uploadFileBtn">
                    <input type="hidden" name="avatar" id="uploadFilePath" value="{{$user->avatar ??'/admin/images/no-profile.jpg' }}">
                    <x-main::input-error :messages="$errors->get('avatar')" class="mt-2"/>
                </x-main::box>
            </div>
            <x-main::box class="mb-6">

                <h3>{{__('extra information')}}</h3>
                <p class="p text-sm">{{__('the below information are unnecessary. if you would not like to share this information with others in your public profile page uncheck the checkbox beside each item')}}
                    .</p>
                <p class="p text-sm">{{__('national code, national number and finance number are aut of reach of others but admins of this website')}}
                    .</p>
                <div class="grid md:grid-cols-2 gap-6 mb-6">

                    @foreach(array_column(\Modules\Main\Enums\UserMetaDataItems::cases(), 'name')  as $item)
                        @php($random='extra-'.rand(1000,9999))
                        <div class="">
                            @php($meta= $user->getMeta('extra_info') ? json_decode($user->getMeta('extra_info')->value , true) : collect([]))
                            <div class="flex items-center gap-3">
                                <x-main::input-checkbox name="meta[{{$item}}][status]"
                                                        :checked="old('meta.'.$item.'.status') || isset($meta[$item]['status'])"/>
                                <x-main::input-label for="{{$random}}" value="{{__($item)}}"/>
                            </div>
                            <x-main::input-text id="{{$random}}" class="block mt-1 w-full" type="text"
                                                name="meta[{{$item}}][value]"
                                                :value="old('meta.'.$item.'.value') ?? $meta[$item]['value'] ?? ''"/>

                            <x-main::input-error :messages="$errors->get('meta.'.$item.'.status')" class="mt-2"/>
                            <x-main::input-error :messages="$errors->get('meta.'.$item.'.value')" class="mt-2"/>
                            <x-main::input-error :messages="$errors->get('meta.'.$item)" class="mt-2"/>
                        </div>
                    @endforeach
                </div>
                <div class="mb-6">
                    <div class="flex items-center gap-3">
                        <x-main::input-checkbox name="meta[about][status]"
                                                :checked="old('meta.about.status') || isset($meta['about']['status'])"/>
                        <x-main::input-label for="about" value="{{__('about')}}"/>
                    </div>

                    <x-main::input-textarea rows="6" id="about" class="block mt-1 w-full" name="meta[about][value]"
                    >{{old('meta.about.value') ?? $meta['about']['value'] ?? ''}}</x-main::input-textarea>

                    <x-main::input-error :messages="$errors->get('meta.'.'about'.'.status')" class="mt-2"/>
                    <x-main::input-error :messages="$errors->get('meta.'.'about'.'.value')" class="mt-2"/>
                    <x-main::input-error :messages="$errors->get('meta.'.'about')" class="mt-2"/>
                </div>
                <div class="flex items-center justify-end">
                    <x-main::button-primary>
                        {{__('update')}}
                    </x-main::button-primary>
                </div>
            </x-main::box>

            <x-main::box class="mb-6">

                <div class="flex gap-3 justify-between items-center">
                    <div class="">
                        <div class="flex items-center gap-6 mb-3 ">
                            <x-main::input-label class="!mb-0" :value="__('your id')"/>
                            <span class="p">{{$user->slug}}</span>
                        </div>
                        <div class="flex items-center gap-6">
                            <a href="{{route('users.show',$user)}}" target="_blank"
                               class="flex items-center gap-6 regular">
                                {{__('your page')}}:
                                <i class="tkicon icon eye" size="16"></i>
                            </a>
                        </div>
                    </div>

                </div>
            </x-main::box>
            <input type="hidden" class="hidden" id="userIdentifier" name="identifier" value="{{\Illuminate\Support\Facades\Crypt::encrypt($user->id)}}">
        </form>
    @endsection

</x-main::panel-editor-layout>
