@can('software-read')

    <x-main::accordion-nav :title="__('solutions')" icon="vscode" class="" :active="request()->routeIs('admin.solutions.*')">
        <x-main::accordion-link href="{{route('admin.solutions.index')}}" :title="__('all :title',['title'=>__('solutions')])" :active="request()->routeIs('admin.solutions.index')">
            {{__(':title list',['title'=>__('solutions')])}}
        </x-main::accordion-link>
        @can('software-create')
        <x-main::accordion-link href="{{route('admin.solutions.create')}}" :title="__('new :title',['title'=>__('solution')])" :active="request()->routeIs('admin.solutions.create')">
            {{__('new :title',['title'=>__('solution')])}}
        </x-main::accordion-link>
        @endcan
    </x-main::accordion-nav>
@endcan
@can('software-read')
    <x-main::accordion-nav :title="__('platforms')" icon="puzzle" class="" :active="request()->routeIs('admin.platforms.*')">
        <x-main::accordion-link href="{{route('admin.platforms.platformPages.index')}}" :title="__('all :title',['title'=>__('pages')])" :active="request()->routeIs('admin.platforms.platformPages.index')">
            {{__(':title list',['title'=>__('pages')])}}
        </x-main::accordion-link>
        @can('software-create')
            <x-main::accordion-link href="{{route('admin.platforms.platformPages.create')}}" :title="__('new :title',['title'=>__('page')])" :active="request()->routeIs('admin.platforms.platformPages.create')">
                {{__('new :title',['title'=>__('page')])}}
            </x-main::accordion-link>
        @endcan
    </x-main::accordion-nav>
@endcan

