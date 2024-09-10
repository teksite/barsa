@can('course-read')
    <x-main::accordion-nav :title="__('courses')" icon="education" class=""
                           :active="request()->routeIs(['admin.courses.*','admin.episodes.*'])">

        <x-main::accordion-link href="{{route('admin.courses.index')}}" :title="__('all :title',['title'=>__('courses')])"
                                :active="request()->routeIs('admin.courses.index')">
            {{__(':title list',['title'=>__('courses')])}}
        </x-main::accordion-link>

        <x-main::accordion-link href="{{route('admin.courses.groups.index')}}" :title="__('all :title',['title'=>__('categories')])"
                                :active="request()->routeIs('admin.courses.groups.index')">
            {{__(':title list',['title'=>__('categories')])}}
        </x-main::accordion-link>


        <x-main::accordion-link href="{{route('admin.episodes.index')}}" :title="__('all :title',['title'=>__('episodes')])"
                                :active="request()->routeIs('admin.episodes.index')">
            {{__(':title list',['title'=>__('episodes')])}}
        </x-main::accordion-link>

        @can('course-user-edit')
        <x-main::accordion-link href="{{route('admin.courses.users.index')}}" :title="__('accessibility')"
                                :active="request()->routeIs(['admin.courses.users.*', 'admin.courses.roles.*'])">
            {{__('accessibility')}}
        </x-main::accordion-link>
        @endcan
    </x-main::accordion-nav>
@endcan
