@can('catalog-read')
    <x-main::accordion-nav :title="__('catalog')" icon="book-open" class="" :active="request()->routeIs('admin.catalogs.*')">

        <x-main::accordion-link href="{{route('admin.catalogs.index')}}" :title="__('all :title',['title'=>__('catalogs')])"
                                :active="request()->routeIs('admin.catalogs.index')">
            {{__(':title list',['title'=>__('catalogs')])}}
        </x-main::accordion-link>
        @can('catalog-create')
            <x-main::accordion-link href="{{route('admin.catalogs.create')}}"
                                    :title="__('create a new :title',['title'=>'catalog'])"
                                    :active="request()->routeIs('admin.catalogs.create')">
                {{__('new :title',['title'=>__('catalog')])}}
            </x-main::accordion-link>
        @endcan

    </x-main::accordion-nav>
@endcan
