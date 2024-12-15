<x-main::admin-list-layout>
        @section('title' , __(':title list',['title'=>__('catalogs')]))
        @section('header-description' , __("in this window you can see all :title", ['title'=>__('catalogs')]))

        @section('hero-start-section')
            @can('catalog-create')
                <x-main::link.header :title="__('new :title',['title' =>__('catalog')])" :href="route('admin.catalogs.create')"/>
            @endcan
                @can('catalog-delete')
                    <x-main::link.trash :route="route('admin.catalogs.trash.index')" count="{{$trashCount}}"/>
                @endcan
        @endsection
        @section('hero-end-section')
            <x-main::search/>
        @endsection

    @section('main')

        <x-main::box>
            <x-main::table :header="['id'=>'#','image' ,'title'=>'title' ,'created_at'=>'created at',]">
                @if($catalogs->count())
                    @foreach($catalogs as $key=>$catalog)
                        <tr class="group hover:bg-slate-100">
                            <td class="p-3">{{$catalogs->firstItem() + $key}}</td>
                            <td class="p-3"><img src="{{$catalog->featured_image}}" alt="{{$catalog->title}}" width="50" height="150"></td>
                            <td class="p-3">{{$catalog->title}}</td>
                            <td class="p-3">{{$catalog->created_at}}</td>
                            <td class="p-3">
                                <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                    @can('catalog-edit')
                                        <x-main::link.edit :route="route('admin.catalogs.edit' , $catalog)" title="{{$catalog->title}}"/>
                                    @endcan
                                        <x-main::link.show :route="route('admin.catalogs.show' , $catalog)" title="{{$catalog->title}}"/>

                                    @can('catalog-delete')
                                        <x-main::link.delete :route="route('admin.catalogs.destroy' , $catalog)" title="{{$catalog->title}}"/>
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
                @if($catalogs?->links())
                    <x-slot:foot>
                        <tr>
                            <td colspan="4" class="p-3">
                                {{$catalogs->appends($_GET)->links()}}
                            </td>
                        </tr>
                    </x-slot:foot>
                @endif
            </x-main::table>
        </x-main::box>
    @endsection

</x-main::admin-list-layout>

