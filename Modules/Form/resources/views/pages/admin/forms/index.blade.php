<x-main::admin-layout>
    @section('title' , __(':title list',['title'=>__('forms')]))
    @section('header-description' , __("in this window you can see all :title", ['title'=>__('forms')]))

    @section('hero-start')
        @can('form-create')
            <x-main::link-header :title="__('new :title',['title' =>__('form')])" :href="route('admin.forms.create')"/>
        @endcan

    @endsection

    @section('hero-end')
        <x-main::search/>
    @endsection

    <x-main::box>
        <x-main::table :header="['#','id'=>'id','title'=>__('title'),__('total'),__('total unseens'),]">
            @if($forms->count())
                @foreach($forms as $form)
                    <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                        <td class="p-3">{{$forms->firstItem() + $loop->index}}</td>
                        <td class="p-3">{{$form->id}}</td>
                        <td class="p-3">{{$form->title}}</td>
                        <td class="p-3">{{$form->receives->count()}}</td>
                        <td class="p-3 font-bold">{{$form->receives()->whereNull('read_at')->count()}}</td>
                        <td class="p-3">
                            <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                @can('form-receive-read')
                                    <x-main::link-sub :route="route('admin.forms.receives.index' , $form)"
                                                       title="{{__('receives')}}"/>
                                @endcan
                                @can('form-edit')
                                    <x-main::link-edit :route="route('admin.forms.edit' , $form)"
                                                       title="{{$form->name}}"/>
                                @endcan

                                @can('form-delete')
                                    <x-main::link-delete :route="route('admin.forms.destroy' , $form)"
                                                         title="{{$form->name}}"/>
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
            @if($forms?->links())
                <x-slot:foot>
                    <tr>
                        <td colspan="4" class="p-3">
                            {{$forms->appends($_GET)->links()}}
                        </td>
                    </tr>
                </x-slot:foot>
            @endif
        </x-main::table>
    </x-main::box>
</x-main::admin-layout>
