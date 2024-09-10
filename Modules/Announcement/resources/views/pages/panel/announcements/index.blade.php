<x-main::panel-layout>
    @section('title',__('announcements'))
    @section('hero-start')
        <h2>
            @if(!request()->status)
                {{__('all :title',['title'=>__('announcements')])}}
            @elseif(request()->status =='seen')
                {{__('seen :title',['title'=>__('announcements')])}}
            @elseif(request()->status)
                {{__('unseen :title',['title'=>__('announcements')])}}

            @endif
        </h2>
    @endsection
    @section('hero-end')
        @include('announcement::layouts.panel.partials.announcement-menu')
    @endsection

    @if(!request()->status)
        <div class="mb-6">
            <ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach($pinnedAnnouncements as $announcement)
                    <li class="p-3 border-2 border-orange-300 {{$announcement->pivot->read_at ? 'text-gray-300 dark:text-gray-600' : ''}} bg-white dark:bg-slate-800 rounded-2xl overflow-hidden">
                        <div class="flex items-center gap-3">
                            <i class="tkicon icon pin fill-none stroke-current" size="32"></i>
                            <a href="{{route('panel.announcements.show',$announcement)}}">
                            <span class="block {{$announcement->pivot->read_at ?: 'font-bold'}} text-lg min-w-fit">
                                {{$announcement->title}}
                            </span>
                            </a>
                        </div>

                        <div class="flex items-center justify-end text-xs mt-1">
                            <a href="{{route('panel.announcements.show',$announcement)}}"
                               class="regular">{{__('read')}}</a>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($announcements->count())
        <ul class="space-y-1 mb-6">
            @foreach($announcements as $announcement)
                <li>
                    <x-main::box
                        class="flex items-center justify-between gap-6 hover:bg-gray-100 dark:hover:bg-gray-600">
                        <div>
                                <span
                                    class="{{$announcement->pivot->read_at ?: 'font-bold'}}">{{$announcement->title}}</span>
                            <span class="flex text-sm">
                                   {{__('read at')}} : {{$announcement->user()->pivot->read_at}}
                                </span>
                        </div>
                        <a href="{{route('panel.announcements.show',$announcement)}}"
                           class="regular text-sm">{{__('read')}}</a>
                    </x-main::box>
                </li>
            @endforeach
        </ul>
    @endif

    <div class="my-3">
        <form action="{{route('panel.announcements.mark.all')}}" method="POST">
            @csrf @method('PATCH')
            <div class="inline-flex items-center gap-1 bg-white dark:bg-slate-600 border border-slate-200 rounded-xl pe-3">
                <x-main::input-select name="actionType[]">
                    <option value="*">{{__('mark as read')}}</option>
                </x-main::input-select>
                <button class="px-3 py-1">{{__('do it')}}</button>
            </div>
        </form>
    </div>
</x-main::panel-layout>
