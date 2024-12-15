@canany(['job-opportunity-read','job-demand-read'])
    @can('job-opportunity-create')
        <x-main::accordion.nav :title="__('job opportunities')" icon="briefcase" :active="request()->routeIs('admin.occupations.*')">

            <x-main::accordion.link href="{{route('admin.occupations.opportunities.index')}}" :title="__('all :title' ,['title'=>__('opportunities')])"
                                    :active="request()->routeIs('admin.occupations.opportunities.index')">
                {{__(':title list' ,['title'=>__('opportunities')])}}
            </x-main::accordion.link>
            @endcan

            @can('job-demand-read')
                <x-main::accordion.link href="{{route('admin.occupations.demands.index')}}" :title="__('all :title' ,['title'=>__('demands')])"
                                        :active="request()->routeIs('admin.occupations.demands.index')">
                    {{__(':title list' ,['title'=>__('demands')])}}
                </x-main::accordion.link>
            @endcan

        </x-main::accordion.nav>
    @endcanany
