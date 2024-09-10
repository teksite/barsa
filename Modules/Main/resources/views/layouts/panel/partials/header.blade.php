<header class="mb-6 p-3 flex justify-between">
        <div class="flex gap-1 items-center tp font-bold text-white">
            <i class="tkicon icon home fill-white stroke-blue-600"></i>
            <span>{{__('user panel')}} / @yield('title')</span>
        </div>
        <div class="flex items-center justify-end gap-3 text-white">
            <button role="button" type="button" class="text-white xl:hidden" x-data="" x-on:click.prevent="$dispatch('open-aside', 'openSidebar')">
                <i class="tkicon icon bar fill-current stroke-current"></i>
            </button>
            <x-main::day-night class="icon text-white"/>
            <a href="/" class="" title="{{__('visit :title',['title'=>__('website')])}}">
                <i class="tkicon world fill-none stroke-white"></i>
            </a>
        </div>
</header>

