<header @click.away="sidebar=false" class="sticky top-0 z-50 transition-transform duration-300 ease-in-out"  id="headerSite">
    <div class=" bg-white grid grid-cols-2 lg:grid-cols-12 items-center border-b border-slate-200 px-3 z-30 w-full">
        <div class="lg:col-span-3">
            <a href="/" class="inline-flex items-center justify-start gap-1 p-1">
                <img src="{{'/uploads/logo/logo-75x56.png'}}" alt="{{config('app.name')}}" width="75" height="56"
                     decoding="sync" fetchPriority="high" loading="eager">
                <span class="hidden md:block lg:hidden xl:block font-bold min-w-fit w-fit text-2xl">
                    {{config('app.name')}}
                </span>
            </a>
        </div>
        <nav class="hidden lg:flex lg:col-span-6  items-center justify-center">
            <div x-data="{showSearch:false}" class="flex items-center gap-6"  @click.away="showSearch=false">
                <div class="w-full" :class=" !showSearch ? 'block': 'hidden' ">
                    <x-menus.menu menu="header-menu-start"/>
                </div>
                <div id="searchHeader" class="w-full" :class=" showSearch ? 'block': 'hidden' ">
                    <x-search/>
                </div>
                <button type="button" role="button" aria-controls="searchHeader" x-bind:aria-expanded="showSearch"
                        @click="showSearch=!showSearch" :class=" !showSearch ? 'block': 'hidden'" aria-label="{{__('search')}}">
                    <i class="tkicon magnifier stroke-slate-600 fill-none"></i>
                </button>
            </div>

        </nav>
        <div class="lg:col-span-3 flex items-center justify-end gap-6">
{{--            <x-day-night/>--}}
            <x-profile-button/>
            <button  @click="togglesSidebar()" type="button" role="button" class="lg:hidden" x-bind:aria-expanded="sidebar"
                     aria-controls="aside-header-menu"  x-bind:aria-label="sidebar ? '{{__('close menu')}}' : '{{__('open menu')}}'" x-bind:title="sidebar ? '{{__('close menu')}}' : '{{__('open menu')}}'">
                <i class="tkicon bar fill-blue-600 stroke-blue-600 block border border-blue-600 rounded-lg p-1" size="28"></i>
            </button>
            <a href="/demo-request" id="header-cta" title="{{__('request a time for demo')}}"
               class="border border-primary-900 rounded-lg px-3 py-2 regular font-bold hidden lg:flex items-center justify-center text-xs transition-all duration-150 ease-linear bg-transparent hover:bg-primary-900 text-primary-900 hover:text-gray-50 hover:stroke-gray-50 gap-1">
                <i class="tkicon present fill-none stroke-current"></i>
                <span class="hidden md:block">
                {{__('request demo')}}
            </span>
            </a>
        </div>
    </div>

    @include('layouts.client.partials.mobile-aside')
</header>
