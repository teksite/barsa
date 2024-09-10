<div>
    @auth()
        <div class="sm:flex sm:items-center sm:mx-3 w-full">
            <x-dropdown align="left" width="min-w-fit" contentClasses="bg-white dark:bg-slate-800 w-56">
                <x-slot name="trigger">
                    <button title="{{__('profile')}}" type="button" role="button"
                            class="inline-flex items-center border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                        <img src="{{auth()->user()->avatar}}" alt="" width="40" height="40" class="rounded-full border border-slate-200">
                        <span class="ml-1">
                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                      d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                      clip-rule="evenodd"/>
                            </svg>
                        </span>
                    </button>
                </x-slot>

                <x-slot name="content">

                    <div class="relative  text-gray-700 dark:text-gray-200">
                        <span class="font-bold block" id="profile-button-name">{{ auth()->user()->name }}</span>
                        <span class="text-sm block" id="profile-button-username">{{ auth()->user()->username }}</span>
                        <span class="absolute inset-y-0 border-l-2 border-dotted border-slate-400 -start-1.5"></span>
                    </div>
                    <hr class="my-1">
                    <ul class="space-y-1">
                        @can('client-panel')
                            <li class="hover:bg-gray-50 dark:hover:bg-slate-700">
                                <a href="{{route('panel.announcements.index')}}"
                                   class="inline-flex gap-1 items-center text-gray-700 dark:text-gray-200 text-sm">
                                    <i class="tkicon bell-ring fill-none stroke-gray-700 dark:stroke-gray-200 "
                                       size="16"></i>
                                    {{__('announcements')}}
                                    <span class="bg-red-600 text-gray-50 leading-none w-4 h-4 flex items-center justify-center rounded-full">
                                        {{auth()->user()->announcements()->whereNull('read_at')->count()}}
                                    </span>
                                </a>
                            </li>
                            <li class="hover:bg-gray-50 dark:hover:bg-slate-700">
                                <a href="{{route('panel.index')}}"
                                   class="inline-flex gap-1 items-center text-gray-700 dark:text-gray-200 text-sm">
                                    <i class="tkicon user fill-none stroke-gray-700 dark:stroke-gray-200 "
                                       size="16"></i>
                                    {{__('user panel')}}
                                </a>
                            </li>
                            @if(\Nwidart\Modules\Facades\Module::isAvailable('Academy'))
                            <li>
                                <a href="{{route('courses.index')}}"
                                   class="inline-flex gap-1 items-center text-gray-700 dark:text-gray-200 text-sm">
                                    <i class="tkicon education fill-none stroke-gray-700 dark:stroke-gray-200 "
                                       size="16"></i>
                                    {{__('available courses')}}
                                </a>
                            </li>
                            @endif
                        @endcan
                        @if(Route::has('users.show'))
                            <li class="hover:bg-gray-50 dark:hover:bg-slate-700">
                                <a href="{{route('users.show', auth()->user())}}"
                                   class="inline-flex gap-1 items-center text-gray-700 dark:text-gray-200 text-sm">
                                    <i class="tkicon eye fill-none stroke-gray-700 dark:stroke-gray-200 " size="16"></i>
                                    {{__('your page')}}
                                </a>
                            </li>
                        @endif
                        <li>
                            <hr class="my-1">
                            <div class="flex justify-end">
                                <x-logout/>
                            </div>
                        </li>
                    </ul>
                </x-slot>
            </x-dropdown>
        </div>
    @else
        <a href="{{route('login')}}"
           class="text-gray-700 dark:text-gray-200 py-3 px-6 flex items-center gap-1 min-w-max shadow rounded-lg">
            <span class="font-bold text-sm">{{__('log in')}}</span>
        </a>
    @endauth
</div>
