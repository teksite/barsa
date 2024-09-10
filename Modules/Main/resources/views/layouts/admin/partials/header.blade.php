<header class="p-3 mb-6">

    <div class="mb-6 flex justify-between">
        <div class="flex gap-1 items-center p fill-current text-xs font-bold">
            <i class="tkicon home stroke-gray-600"></i>
            <span>{{__('admin dashboard')}}</span>
        </div>
        <div class="flex items-center justify-end gap-3">

            <x-main::day-night class=""/>
            <a href="/" class="p fill-none stroke-current" title="{{__('visit :title',['title'=>__('website')])}}">
                <i class="tkicon world"></i>
            </a>
            @auth()
                <a href="{{route('panel.index')}}"
                   class="flex gap-1 justify-start items-center text-gray-600 font-bold"
                   title="{{auth()->user()->name}}">
                    <i class="tkicon fill-current stroke-0 user" size="24"></i>
                </a>
            @endauth
            <button  @click="togglesSidebar()" type="button" role="button">
                <i class="tkicon bar fill-blue-600 stroke-blue-600 block border border-blue-600 rounded-lg p-1" size="18"></i>
            </button>
        </div>
    </div>
    <div class="text-2xl font-bold text-slate-50 mb-6">

    </div>
    <div class="text-sm font-bold p mb-6 flex flex-col gap-3">
        @yield('header-description')
    </div>
    <div class="w-full min-h-64 bg-admin-1 bg-cover bg-center bg-no-repeat overflow-hidden  rounded-xl">
        <div class="w-full min-h-64 bg-blue-950/20 flex items-center p-6">
            <h1 class="text-white">
                @yield('title')
            </h1>
        </div>
    </div>
    <div
        class="w-11/12 mx-auto bg-white/50 backdrop-blur-2xl px-6 h-20 -mt-10 rounded-xl flex justify-between p-1 items-center">
        <div class="flex items-center justify-start gap-3 ">
            @yield('hero-start')
        </div>
        <div class="flex items-center justify-end gap-3">
            @yield('hero-end')
        </div>
    </div>
</header>
