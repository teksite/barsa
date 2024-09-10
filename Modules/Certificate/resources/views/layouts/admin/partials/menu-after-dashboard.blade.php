@can('certificate-read')
    <x-main::accordion-nav :title="__('certificates')" icon="certification" class=""
                           :active="request()->routeIs('admin.certificates.*')">
        <x-main::accordion-link href="{{route('admin.certificates.groups.index')}}" :title="__('groups')"
                                :active="request()->routeIs('admin.certificates.groups.index')">
            {{__(':title list',['title'=>__('groups')])}}
        </x-main::accordion-link>
        <x-main::accordion-link href="{{route('admin.certificates.index')}}" :title="__('certificates')"
                                :active="request()->routeIs('admin.certificates.index')">
            {{__(':title list',['title'=>__('certificates')])}}
        </x-main::accordion-link>
    </x-main::accordion-nav>
@endcan
