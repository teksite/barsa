@canany(['form-read','form-receive-read'])
    <x-main::accordion-nav :title="__('forms')" icon="form" class=""
                           :active="request()->routeIs('admin.forms.*')">
        <x-main::accordion-link href="{{route('admin.forms.index')}}" :title="__('all :title',['title'=>__('forms')])"
                                :active="request()->routeIs('admin.forms.index')">
            {{__('all :title',['title'=>__('forms')])}}
        </x-main::accordion-link>
        @can('form-create')
        <x-main::accordion-link href="{{route('admin.forms.create')}}" :title="__('create a new :title',['title'=>__('form')])"
                                :active="request()->routeIs('admin.forms.create')">
            {{__('new :title',['title'=>__('form')])}}
        </x-main::accordion-link>
        @endcan
        @can('form-receive-read')
        <x-main::accordion-link href="{{route('admin.forms.all.receives.index')}}" :title="__('all :title',['title'=>__('receives')])"
                                    :active="request()->routeIs('admin.forms.all.receives.index')">
                {{__(':title list',['title'=>__('receives')])}}
               <x-main::badge :count="\Modules\Form\Models\FormReceive::query()->whereNull('read_at')->count()"/>
            </x-main::accordion-link>
        @endcan
        @can('form-receive-export')
            <x-main::accordion-link href="{{route('admin.forms.receives.export.index')}}" :title="__('export')"
                                    :active="request()->routeIs('admin.forms.receives.export.index')">
                {{__('export')}}
            </x-main::accordion-link>
        @endcan
        <x-main::accordion-link href="{{route('admin.forms.analytics.show')}}" :title="__('analytics')"
                                :active="request()->routeIs('admin.forms.analytics.show')">
            {{__('analytics')}}
        </x-main::accordion-link>
    </x-main::accordion-nav>
@endcanany
