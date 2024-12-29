@can('document-read')
    <x-main::accordion.nav :title="__('documentaries')" icon="code" class="" :active="request()->routeIs('admin.documentaries.*')">
        @can('document-read')
        <x-main::accordion.link href="{{route('admin.documentaries.documents.index')}}" :title="__('all :title',['title'=>__('documents')])" :active="request()->routeIs('admin.documentaries.documents.index')">
            {{__(':title list',['title'=>__('documents')])}}
        </x-main::accordion.link>
        @endcan
    @can('document-read')
        <x-main::accordion.link href="{{route('admin.documentaries.categories.index')}}" :title="__('all :title',['title'=>__('categories')])" :active="request()->routeIs('admin.documentaries.categories.index')">
            {{__(':title list',['title'=>__('categories')])}}
        </x-main::accordion.link>
        @endcan

    </x-main::accordion.nav>
@endcan
