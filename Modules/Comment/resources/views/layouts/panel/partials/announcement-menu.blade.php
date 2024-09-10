<div class="flex items-stretch flex-1 ">
    @if(request()->status)
        <a href="{{route('panel.announcements.index')}}"
           class="min-w-fit rounded-lg p-1 aspect-square flex items-center justify-center flex-col regular border border-slate-200 {{request()->routeIs('panel.users.edit') ? 'bg-gray-200 dark:bg-gray-900': ''}}">
            <i class="tkicon list fill-none stroke-blue-600"></i>
            <span class="text-sm">
            {{__('all')}}
        </span>
        </a>
       @endif
        @if(request()->status != 'seen')
            <a href="{{route('panel.announcements.index')}}?status=seen"
               class="min-w-fit rounded-lg p-1 aspect-square flex items-center justify-center flex-col regular border border-slate-200 {{request()->routeIs('panel.users.edit') ? 'bg-gray-200 dark:bg-gray-900': ''}}">
                <i class="tkicon eye fill-none stroke-blue-600"></i>
                <span class="text-sm">
            {{__('seen')}}
        </span>
            </a>
        @endif
        @if(request()->status != 'unseen')
            <a href="{{route('panel.announcements.index')}}?status=unseen"
               class="min-w-fit rounded-lg p-1 aspect-square flex items-center justify-center flex-col regular border border-slate-200 {{request()->routeIs('panel.users.edit') ? 'bg-gray-200 dark:bg-gray-900': ''}}">
                <i class="tkicon eye-off fill-none stroke-blue-600"></i>
                <span class="text-sm">
            {{__('unseen')}}
        </span>
            </a>
        @endif

</div>
