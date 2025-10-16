<x-lareon::admin-list-layout>
    @section('title', __(':title list',['title'=>__('catalogs')]))
    @section('description', __('a catalog helps clients view and compare products or services in one organized place'))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.catalogs.create')" :title="__('create a new one')" color="create" can="admin.catalog.create"/>
        <x-lareon::link.trash :count="$count" :href="route('admin.catalogs.trash.index')" :title="__('trash :title',['title'=>__('catalogs')])" color="create" can="admin.catalog.create"/>
    @endsection
    @section('list')
        <x-lareon::box>
            <x-lareon::table :headers="['id'=>'#',__('image'),'title'=>__('title'),]">
                @if(count($catalogs))
                @foreach($catalogs as $key=>$catalog)
                    <tr>
                        <td class="p-3">{{$catalogs->firstItem() + $key}}</td>
                        <td class="p-3"><img src="{{$catalog->featured_image}}" alt="{{$catalog->title}}" width="90" height="60" loading="lazy" decoding="async" fetchpriority="low"></td>
                        <td>{{$catalog->title}}</td>
                        <td>
                            <div class="action">
                                <x-lareon::link.show :href="$catalog->path()"/>
                                <x-lareon::link.edit :href="route('admin.catalogs.edit' , $catalog)" can="admin.catalog.edit"/>
                                <x-lareon::link.delete :href="route('admin.catalogs.destroy' , $catalog)" can="admin.catalog.delete"/>
                            </div>
                        </td>
                    </tr>
                @endforeach
                @else
                    <tr>
                        <td colspan="6">
                            <p class="text-center">
                                {{__('no item has been found')}}.
                            </p>
                        </td>
                    </tr>
                @endif
            </x-lareon::table>
            {{$catalogs->appends($_GET)->links()}}
        </x-lareon::box>
    @endsection

</x-lareon::admin-list-layout>
