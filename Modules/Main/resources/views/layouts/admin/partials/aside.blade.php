@php use Nwidart\Modules\Facades\Module; @endphp
<aside class="fixed inset-y-0 start-0 block w-full p-0 py-3 overflow-hidden transition-all duration-200 ease-in-out border-0 z-10 max-w-64 rounded-2xl"
    id="aside-admin-menu" :class="sidebar ? 'translate-x-0 xl:mx-3' : 'translate-x-full'">
    <div
        class="flex flex-col w-full bg-slate-50 dark:bg-slate-800 dark:shadow-none rounded-lg shadow-xl justify-between h-full">
        <div class="flex gap-3 items-center justify-start min-h-fit h-fit px-3 py-1">
            <x-logo-project class="w-12 h-auto"/>
            <span class="flex flex-col gap-1 text-gray-900 dark:text-gray-50 font-bold text-menu">
                <span>{{config('app.name')}}</span>
            </span>
        </div>
        <hr class="h-px mt-0 bg-transparent bg-gradient-to-r from-transparent via-black/40 to-transparent dark:bg-gradient-to-r dark:from-transparent dark:via-white dark:to-transparent">
        <nav id="menuList" class="h-full overflow-y-scroll">
            <ul class="py-1 px-1">

                <x-main::nav-link :title="__('home')" icon="home" :href="route('admin.index')" :active="request()->routeIs('admin.index')" class="mt-12  mb-3"/>
                {!! Module::getMenu('admin','menu-after-dashboard') !!}

                {!! Module::getMenu('admin','menu-before-setting') !!}
                @can('app-setting')
                    <x-main::accordion-nav :title="__('site setting')" icon="gears" class="mt-12  mb-3"
                                           :active="request()->routeIs('admin.settings.*')">
                        <x-main::accordion-link href="{{route('admin.settings.info')}}" :title="__('information')"
                                                :active="request()->routeIs('admin.settings.info')">
                            {{__('information')}}
                        </x-main::accordion-link>
                        <x-main::accordion-link href="{{route('admin.settings.edit')}}" :title="__('settings')" :active="request()->routeIs('admin.settings.edit')">
                            {{__('settings')}}
                        </x-main::accordion-link>
                        <x-main::accordion-link href="{{route('admin.settings.caches.index')}}" :title="__('all :title',['title'=>__('widgets')])"
                                                :active="request()->routeIs('admin.settings.caches.index')">
                            {{__(':title list',['title'=>__('caches')])}}
                        </x-main::accordion-link>
                        <x-main::accordion-link href="{{route('admin.settings.htaccess.edit')}}" :title="__('htaccess')"
                                                :active="request()->routeIs('admin.settings.htaccess.edit')">
                            {{__('htaccess')}}
                        </x-main::accordion-link>
                        {!! Module::getMenu('admin','menu-setting') !!}
                        <x-main::accordion-link href="{{route('admin.settings.backups.index')}}" :title="__('backup')"
                                                :active="request()->routeIs('admin.settings.backups.index')">
                            {{__('backup')}}
                        </x-main::accordion-link>

                    </x-main::accordion-nav>

                    <x-main::nav-link :title="__('modules')" icon="usb" :href="route('admin.modules.index')" class="mb-12" :active="request()->routeIs('admin.modules.index')"/>
                @endcan
                {!! Module::getMenu('admin','menu-after-setting') !!}

                {!! Module::getMenu('admin','menu-before-appearance') !!}
                <x-main::accordion-nav class="mt-12  mb-3" :title="__('appearance')" icon="brush" :active="request()->routeIs('admin.appearance.*') || \Illuminate\Support\Str::contains(url()->current() , 'appearance')">
                    <x-main::accordion-link href="{{route('admin.appearance.icons.index')}}" :title="__('all :title',['title'=>__('icons')])" :active="request()->routeIs('admin.appearance.icons.index')">
                        {{__(':title list',['title'=>__('icon')])}}
                    </x-main::accordion-link>

                    <x-main::accordion-link href="{{route('admin.appearance.file-manager.index')}}" :title="__('file manager')" :active="request()->routeIs('admin.appearance.file-manager.index')">
                        {{__('file manager')}}
                    </x-main::accordion-link>

                    {!! Module::getMenu('admin','menu-appearance') !!}
                </x-main::accordion-nav>
                {!! Module::getMenu('admin','menu-after-appearance') !!}

                {!! Module::getMenu('admin','menu-before-authorization') !!}
                @canany(['role-read','permission-read'])
                    <x-main::accordion-nav :title="__('authorizations')" icon="lock" class="mt-12  mb-3"
                                           :active="request()->routeIs(['admin.roles.*','admin.permissions.*'])">
                        @can('role-read')
                            <x-main::accordion-link href="{{route('admin.roles.index')}}" :title="__('all :title',['title'=>__('roles')])"
                                                    :active="request()->routeIs('admin.roles.*')">
                                {{__(':title list',['title'=>__('roles')])}}
                            </x-main::accordion-link>
                        @endcan
                        @can('permission-read')
                            <x-main::accordion-link href="{{route('admin.permissions.index')}}"
                                                    :title="__('all :title',['title'=>__('permissions')])"
                                                    :active="request()->routeIs('admin.permissions.*')">
                                {{__(':title list',['title'=>__('permissions')])}}
                            </x-main::accordion-link>
                        @endcan
                    </x-main::accordion-nav>
                @endcan
                {!! Module::getMenu('admin','menu-after-authorization') !!}

                {!! Module::getMenu('admin','menu-before-user') !!}
                @can('user-read')
                    <x-main::accordion-nav :title="__('users')" icon="users" class="mt-12 mb-3"
                                           :active="request()->routeIs('admin.users.*')">

                        <x-main::accordion-link href="{{route('admin.users.index')}}" :title="__('all :title',['title'=>__('users')])"
                                                :active="request()->routeIs('admin.users.index')">
                            {{__(':title list',['title'=>__('users')])}}
                        </x-main::accordion-link>

                        <x-main::accordion-link href="{{route('admin.users.create')}}" :title="__('create a new :title',['title'=>__('user')])"
                                                :active="request()->routeIs('admin.users.create')">
                            {{__('new :title',['title'=>__('user')])}}
                        </x-main::accordion-link>

                        {!! Module::getMenu('admin','menu-user') !!}

                    </x-main::accordion-nav>
                @endcan
                {!! Module::getMenu('admin','menu-after-user') !!}

                {!! Module::getMenu('admin','menu-before-tag') !!}
                @can('tag-edit')
                    <x-main::nav-link :title="__('tags')" icon="tag" :href="route('admin.tags.index')" class="mt-12  mb-3"/>
                @endcan
                {!! Module::getMenu('admin','menu-after-tag') !!}

                {!! \Nwidart\Modules\Facades\Module::getMenu('admin','menu-before-seo') !!}
                @can('seo-edit')
                    <x-main::accordion-nav :title="__('seo')" icon="magnifier" class="mt-12"
                                           :active="request()->routeIs('admin.seo.*')">

                        <x-main::accordion-link href="{{route('admin.seo.robot.edit')}}" :title="__('robot txt')"
                                                :active="request()->routeIs('admin.seo.robot.*')">
                            {{__('Robot.txt')}}
                        </x-main::accordion-link>

                        <x-main::accordion-link href="{{route('admin.seo.sitemap.index')}}" :title="__('sitemap')"
                                                :active="request()->routeIs('admin.seo.sitemap.*')">
                            {{__('sitemap')}}
                        </x-main::accordion-link>

                        <x-main::accordion-link href="{{route('admin.seo.general.edit')}}?type=seo_general"
                                                :title="__('general')"
                                                :active="request()->routeIs('admin.seo.general.*')">
                            {{__('general seo')}}
                        </x-main::accordion-link>

                        {!! \Nwidart\Modules\Facades\Module::getMenu('admin','menu-seo') !!}

                    </x-main::accordion-nav>
                @endcan
                {!! \Nwidart\Modules\Facades\Module::getMenu('admin','menu-after-seo') !!}

            </ul>
        </nav>
        <div class="min-h-fit h-fit px-3 pt-1 pb-3">
            <hr class="h-px mt-0 mb-3 bg-transparent bg-gradient-to-r from-transparent via-black/40 to-transparent dark:bg-gradient-to-r dark:from-transparent dark:via-white dark:to-transparent">
                        <x-main::logout/>
        </div>
    </div>
</aside>
