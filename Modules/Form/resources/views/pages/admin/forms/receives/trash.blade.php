<x-main::trash-layout :indexRoute="route('admin.forms.receives.index' ,$form)"
                      :restoreAllRoute="route('admin.forms.receives.trash.restore' ,$form)"
                      :deleteAllRoute="route('admin.forms.receives.trash.flush' ,$form)"
                      :title="__('receives')"
>


    @section('main')
        <x-main::box>
            <x-main::table :header="[__('id'),__('title'),__('deleted at'),]">
                @if($receives->count())
                    @foreach($receives as $receive)
                        <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                            <td class="p-3">{{$receive->id}}</td>
                            <td class="p-3">{{$receive->title ?? $receive->message ?? $receive->name ?? ''}}</td>
                            <td class="p-3">{{$receive->deleted_at}}</td>
                            <td class="p-3">
                                <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                    <form method="POST" action="{{route('admin.forms.receives.trash.prune', [$form,$receive->id])}}"
                                          id="instance-{{$receive->id}}"> @csrf @method('DELETE')
                                    </form>
                                    <a href="#" class="delete-item-btn" target="instance-{{$receive->id}}"
                                       title="{{__('delete')}}">
                                        <i class="tkicon trash fill-none stroke-red-900 dark:stroke-red-600"
                                           size="20"></i>
                                    </a>

                                    <form method="POST" action="{{route('admin.forms.receives.trash.undo', [$form,$receive->id])}}"
                                          id="restore-instance-{{$receive->id}}">
                                        @csrf @method('patch')
                                    </form>
                                    <a href="#" class="restore-item-btn" target="instance-{{$receive->id}}"
                                       title="{{__('restore')}}"
                                       onclick="event.preventDefault();document.getElementById('restore-instance-{{$receive->id}}').submit()">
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
                @if(method_exists($receives , 'link') &&  $receives?->links())
                    <x-slot:foot>
                        <tr>
                            <td colspan="4" class="p-3">
                                {{$receives->appends($_GET)->links()}}
                            </td>
                        </tr>
                    </x-slot:foot>
                @endif
            </x-main::table>
        </x-main::box>

    @endsection


</x-main::trash-layout>
