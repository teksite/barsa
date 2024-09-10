@can('newsletter-read')
    <x-main::accordion-nav :title="__('newsletter')" icon="email" class=""
                           :active="request()->routeIs('admin.newsletters.*')">
        <x-main::accordion-link href="{{route('admin.newsletters.mails.index')}}"
                                :title="__('all :title',['title'=>__('mails')])"
                                :active="request()->routeIs('admin.newsletters.mails.index')">
            {{__(':title list' ,['title'=>__('mails')])}}
        </x-main::accordion-link>
        @can('newsletter-send')
            <x-main::accordion-link href="{{route('admin.newsletters.send.index')}}" :title="__('send')"
                                    :active="request()->routeIs('admin.newsletters.send.index')">
                {{__('send')}}
            </x-main::accordion-link>
        @endcan
    </x-main::accordion-nav>
@endcan
