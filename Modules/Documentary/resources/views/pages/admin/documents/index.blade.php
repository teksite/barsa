<x-main::admin-list-layout>
        @section('title' , __(':title list',['title'=>__('documents')]))
        @section('header-description' , __("in this window you can see all :title", ['title'=>__('documents')]))

        @section('hero-start-section')
            @can('document-create')
                <x-main::link.header :title="__('new :title',['title' =>__('document')])" :href="route('admin.documentaries.documents.create')"/>
            @endcan
                @can('document-delete')
                    <x-main::link.trash :route="route('admin.documentaries.documents.trash.index')" count="{{$trashCount}}"/>
                @endcan
        @endsection
        @section('hero-end-section')
            <x-main::search/>
        @endsection

    @section('main')

        <x-main::box>
            <x-main::table :header="['id'=>'#','image' ,'title'=>'title' ,'created_at'=>'created at',]">
                @if($documents->count())
                    @foreach($documents as $key=>$document)
                        <tr class="group hover:bg-slate-100">
                            <td class="p-3">{{$documents->firstItem() + $key}}</td>
                            <td class="p-3"><img src="{{$document->featured_image}}" alt="{{$document->title}}" width="150" height="50"></td>
                            <td class="p-3">{{$document->title}}</td>
                            <td class="p-3">{{$document->created_at}}</td>
                            <td class="p-3">
                                <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                    @can('document-edit')
                                        <x-main::link.edit :route="route('admin.documentaries.documents.edit' , $document)" title="{{$document->title}}"/>
                                    @endcan
                                        <x-main::link.show :route="route('admin.documentaries.documents.show' , $document)" title="{{$document->title}}"/>

                                    @can('document-delete')
                                        <x-main::link.delete :route="route('admin.documentaries.documents.destroy' , $document)" title="{{$document->title}}"/>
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
                @if($documents?->links())
                    <x-slot:foot>
                        <tr>
                            <td colspan="4" class="p-3">
                                {{$documents->appends($_GET)->links()}}
                            </td>
                        </tr>
                    </x-slot:foot>
                @endif
            </x-main::table>
        </x-main::box>
    @endsection

</x-main::admin-list-layout>

