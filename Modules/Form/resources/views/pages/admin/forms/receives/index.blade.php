<x-main::admin-layout>
    @section('title' , __(':title list',['title'=>__('receives')]))
    @section('header-description' , __("in this window you can see all :title", ['title'=>__('receives') ."($form->title)"]))

    @section('hero-start')
          <x-main::link-header :title="__('all :title',['title' =>__('forms')])" :href="route('admin.forms.index')"/>
    @can('form-receive-delete')
            <x-main::link-trash :route="route('admin.forms.receives.trash.index' ,$form)" count="{{$trashCount}}"/>
        @endcan

    @endsection

    @section('hero-end')
        <x-main::search/>
    @endsection

    <x-main::box>
        <x-main::table :header="['#',__('created at'),__('read at'),__('note'),]">
            @if($receives->count())
                @foreach($receives as $receive)
                    <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                        <td class="p-3">{{$receives->firstItem() + $loop->index}}</td>
                        <td class="p-3">{{dateAdapter($receive->created_at)}}</td>
                        <td class="p-3 text-sm">{{$receive->note ?? '-'}}</td>
                        <td class="p-3 flex flex-col justify-center gap-1">
                            <span>
                                {{dateAdapter($receive->read_at) ?? '-'}}
                            </span>
                            <span>
                                {{$receive->user ? $receive->user->name ." ($receive->user_id) " :''}}
                            </span>
                        </td>
                        <td class="p-3">
                            <div class="flex items-center justify-end invisible group-hover:visible gap-3">

                                <x-main::link-show :route="route('admin.forms.receives.edit' ,[$form, $receive])"
                                                   title="{{$receive->name}}"/>

                                @can('form-receive-delete')
                                    <x-main::link-delete
                                        :route="route('admin.forms.receives.destroy' ,[$form, $receive])"
                                        title="{{$receive->name}}"/>
                                @endcan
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
            @if($receives?->links())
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
</x-main::admin-layout>
