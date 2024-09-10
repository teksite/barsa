<x-main::admin-layout>
    @section('title' , __(':title trashes list' ,['title'=>__($title)]))

    @section('header-description')
        <p class="text-slate-50">
            {{__('in this window you can see list of :title trashes, restore them or delete them forever',['title'=>__($title)])}}
        </p>
        <p class="text-red-600 -mb-6">
            {{__('deleting any item from the below list causes you missed it and its related item such as its comments forever')}}
        </p>
    @endsection


    @section('hero-start')
        <x-main::link-header :title="__('all')" :href="$indexRoute"/>
    @endsection

    @section('hero-end')
        {{--restore all--}}
        <form method="POST" action="{{$restoreAllRoute}}" id="restore-trash"> @csrf @method('patch') </form>
        <a href="#" class="restore-trash-btn regular" target="restore-trash"
           title="{{__('restore all')}}"
           onclick="event.preventDefault();document.getElementById('restore-trash').submit()">
            {{__('restore all')}}
        </a>
        {{--clear all--}}
        <form method="POST" action="{{$deleteAllRoute}}" id="flush-trash">@csrf @method('delete')</form>
        <a href="#" class="clear-trash-btn delete-item-btn regular" target="flush-trash"
           title="{{__('clear all')}}">
            {{__('clear all')}}
        </a>
    @endsection

    @yield('main')
    @if(isset($instances) && $instances->count())
        <x-main::box>
            <x-main::table :header="[__('id'),__('title'),__('created at'),__('deleted at'),]">
                @if($instances->count())
                    @foreach($instances as $instance)
                        <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                            <td class="p-3">{{$instance->id}}</td>
                            <td class="p-3">{{$instance->title ?? $instance->name ?? $instance->message?? $instance->label ??  ''}}</td>
                            <td class="p-3">{{$instance->created_at ?? '-'}}</td>
                            <td class="p-3">{{$instance->deleted_at}}</td>
                            <td class="p-3">
                                <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                    <form method="POST" action="{{route($restoreRoute , $instance)}}"
                                          id="instance-{{$instance->id}}"> @csrf @method('DELETE')
                                    </form>
                                    <a href="#" class="delete-item-btn" target="instance-{{$instance->id}}"
                                       title="{{__('delete')}}">
                                        <i class="tkicon trash fill-none stroke-red-900 dark:stroke-red-600"
                                           size="20"></i>
                                    </a>

                                    <form method="POST" action="{{route($deleteRoute , $instance)}}"
                                          id="restore-instance-{{$instance->id}}">
                                        @csrf @method('patch')
                                    </form>
                                    <a href="#" class="restore-item-btn" target="instance-{{$instance->id}}"
                                       title="{{__('restore')}}"
                                       onclick="event.preventDefault();document.getElementById('restore-instance-{{$instance->id}}').submit()">
                                        <i class="tkicon recycle fill-none stroke-green-900 dark:stroke-green-600"
                                           size="20"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="6" class="p-3">
                            <p class="text-center">
                                {{__('no item has been found')}}
                            </p>
                        </td>
                    </tr>
                @endif
                @if(method_exists($instances , 'link') &&  $instances?->links())
                    <x-slot:foot>
                        <tr>
                            <td colspan="4" class="p-3">
                                {{$instances->appends($_GET)->links()}}
                            </td>
                        </tr>
                    </x-slot:foot>
                @endif
            </x-main::table>
        </x-main::box>
    @endif
</x-main::admin-layout>
