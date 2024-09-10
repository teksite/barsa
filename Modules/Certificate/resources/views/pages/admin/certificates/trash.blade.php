<x-main::trash-layout :indexRoute="route('admin.certificates.index')"
                      :restoreAllRoute="route('admin.certificates.trash.restore')"
                      :deleteAllRoute="route('admin.certificates.trash.flush')"
                      :instances="$certificates"
                      deleteRoute="admin.certificates.trash.undo"
                      restoreRoute="admin.certificates.trash.prune"
                      :title="__('certificates')"
>


   {{-- @section('main')
        <x-main::box>
            <x-main::table :header="[__('id'),__('title'),__('deleted at'),]">
                @if($instances->count())
                    @foreach($instances as $instance)
                        <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                            <td class="p-3">{{$instance->id}}</td>
                            <td class="p-3">{{$instance->title ?? $instance->message ?? $instance->name ?? ''}}</td>
                            <td class="p-3">{{$instance->deleted_at}}</td>
                            <td class="p-3">
                                <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                    <form method="POST" action="{{route($wipeRoute , [$instance,...$parameters])}}"
                                          id="instance-{{$instance->id}}"> @csrf @method('DELETE')
                                    </form>
                                    <a href="#" class="delete-item-btn" target="instance-{{$instance->id}}"
                                       title="{{__('delete')}}">
                                        <i class="tkicon trash fill-none stroke-red-900 dark:stroke-red-600"
                                           size="20"></i>
                                    </a>

                                    <form method="POST" action="{{route($undoRoute , [$instance ,...$parameters])}}"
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

    @endsection
--}}

</x-main::trash-layout>
