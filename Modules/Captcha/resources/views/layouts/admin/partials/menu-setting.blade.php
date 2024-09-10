@can('app-setting')
    <x-main::accordion-link href="{{route('admin.settings.captcha.edit')}}?type=google_v2" :title="__('captcha code')"
                            :active="request()->routeIs('admin.settings.captcha.edit')">
        {{__('captcha')}}
    </x-main::accordion-link>
@endcan
