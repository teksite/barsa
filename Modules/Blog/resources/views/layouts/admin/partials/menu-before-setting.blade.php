@can('post-read')
    <x-main::accordion-nav :title="__('posts')" icon="document" class="" :active="request()->routeIs('admin.posts.*') || request()->routeIs('admin.articles.*')">

        <x-main::accordion-link href="{{route('admin.posts.index')}}" :title="__('all :title',['title'=>__('post')])"
                                :active="request()->routeIs('admin.posts.index')">
            {{__(':title list',['title'=>__('posts')])}}
        </x-main::accordion-link>
        @can('post-create')
            <x-main::accordion-link href="{{route('admin.posts.create')}}"
                                    :title="__('create a new :title',['title'=>__('post')])"
                                    :active="request()->routeIs('admin.posts.create')">
                {{__('new :title',['title'=>__('post')])}}
            </x-main::accordion-link>
        @endcan

        <x-main::accordion-link href="{{route('admin.articles.index')}}" :title="__('all :title',['title'=>__('article')])"
                                :active="request()->routeIs('admin.articles.index')">
            {{__(':title list',['title'=>__('articles')])}}
        </x-main::accordion-link>

        @can('post-category-create')
            <x-main::accordion-link href="{{route('admin.posts.categories.index')}}"  :title="__('all :title',['title'=>__('categories')])"
                                    :active="request()->routeIs('admin.posts.categories.index')">
                {{__(':title list',['title'=>__('categories')])}}
            </x-main::accordion-link>
        @endcan

    </x-main::accordion-nav>
@endcan
