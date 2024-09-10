@can('customer-read')
    <x-main::accordion-nav :title="__('customers')" icon="customer" class="" :active="request()->routeIs('admin.customers.*')">

        <x-main::accordion-link href="{{route('admin.customers.index')}}" :title="__('all :title',['title'=>__('customers')])"
                                :active="request()->routeIs('admin.customers.index')">
            {{__(':title list' ,['title'=>__('customers')])}}
        </x-main::accordion-link>
        @can('customer-create')
            <x-main::accordion-link href="{{route('admin.customers.create')}}"
                                    :title="__('create a new :title',['title'=>__('customer')])"
                                    :active="request()->routeIs('admin.customers.edit')">
                {{__('new :title',['title'=>__('customer')])}}
            </x-main::accordion-link>
        @endcan
        @can('customer-edit')
            <x-main::accordion-link href="{{route('admin.customers.attributes.index')}}" :title="__('all :title' ,['title'=>__('attributes')])"
                                    :active="request()->routeIs('admin.customers.attributes.index')">
                {{__(':title list' ,['title'=>__('attributes')])}}
            </x-main::accordion-link>
        @endcan
    </x-main::accordion-nav>
@endcan
