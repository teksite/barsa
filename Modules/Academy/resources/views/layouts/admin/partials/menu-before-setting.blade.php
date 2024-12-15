@can('course-read')
    <x-main::accordion.nav :title="__('academy')" icon="education" class="" :active="request()->routeIs(['admin.academy.*'])">

        <x-main::accordion.link href="{{route('admin.academy.courses.index')}}" :title="__('all :title',['title'=>__('courses')])" :active="request()->routeIs('admin.academy.courses.index')">
            {{__(':title list',['title'=>__('courses')])}}
        </x-main::accordion.link>

        <x-main::accordion.link href="{{route('admin.academy.groups.index')}}" :title="__('all :title',['title'=>__('categories')])" :active="request()->routeIs('admin.academy.groups.index')">
            {{__(':title list',['title'=>__('categories')])}}
        </x-main::accordion.link>


        <x-main::accordion.link href="{{route('admin.academy.episodes.index')}}" :title="__('all :title',['title'=>__('episodes')])"
                                :active="request()->routeIs('admin.academy.episodes.index')">
            {{__(':title list',['title'=>__('episodes')])}}
        </x-main::accordion.link>

        @can('course-user-edit')
        <x-main::accordion.link href="{{route('admin.academy.users.index')}}" :title="__('accessibility')"
                                :active="request()->routeIs(['admin.academy.users.*', 'admin.academy.roles.*'])">
            {{__('accessibility')}}
        </x-main::accordion.link>
        @endcan
    </x-main::accordion.nav>
@endcan
