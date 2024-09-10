<div class="flex items-stretch flex-1 ">
    @can('client-edit')
        <a href="{{route('panel.users.edit')}}"
           class="min-w-fit rounded-lg p-1 aspect-square flex items-center justify-center flex-col regular border border-slate-200 {{request()->routeIs('panel.users.edit') ? 'bg-gray-200 dark:bg-gray-900': ''}}">
            <i class="tkicon user fill-none stroke-blue-600"></i>
            <span class="text-sm">
            {{__('profile')}}
        </span>
        </a>
        <a href="{{route('panel.users.sessions.index')}}"
           class="min-w-fit rounded-lg p-1 aspect-square flex items-center justify-center flex-col regular border border-slate-200 {{request()->routeIs('panel.users.sessions.index') ?'bg-gray-200 dark:bg-gray-900': ''}}">
            <i class="tkicon devices fill-none stroke-blue-600"></i>
            <span class="text-sm">
            {{__('sessions')}}
        </span>
        </a>
    @endcan
    @can('client-password-edit')
        <a href="{{route('panel.users.password.edit')}}"
           class="min-w-fit rounded-lg p-1 aspect-square flex items-center justify-center flex-col regular border border-slate-200 {{request()->routeIs('panel.users.password.edit') ?'bg-gray-200 dark:bg-gray-900': ''}}">
            <i class="tkicon password fill-none stroke-blue-600"></i>
            <span class="text-sm">
            {{__('password')}}
        </span>
        </a>
    @endcan
    @can('client-two-factor-auth')
        <a href="{{route('panel.users.twofactorauth')}}"
           class="min-w-fit rounded-lg p-1 aspect-square flex items-center justify-center flex-col regular border border-slate-200 {{request()->routeIs('panel.users.twofactorauth') ?'bg-gray-200 dark:bg-gray-900': ''}}">
            <i class="tkicon key fill-none stroke-blue-600"></i>
            <span class="text-sm">
            {{__('two factor')}}
        </span>
        </a>
    @endcan


</div>
