@can('app-setting')
    <x-main::accordion-link href="{{route('admin.settings.socialAuth.edit')}}?type=google" :title="__('social authentication')"
                            :active="request()->routeIs('admin.settings.socialAuth.edit')">
        {{__('social authentication')}}
    </x-main::accordion-link>
@endcan
