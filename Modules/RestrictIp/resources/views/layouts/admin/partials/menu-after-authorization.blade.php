@can('app-setting')
    <x-main::nav-link href="{{route('admin.blockedips.index')}}" :title="__('blocked ips')" icon="ban" :active="request()->routeIs('admin.blockedips.index')"/>
@endcan
