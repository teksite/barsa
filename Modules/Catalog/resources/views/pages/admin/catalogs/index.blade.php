<x-main::admin-layout>
    @section('title' , __(':title list',['title'=>__('catalogs')]))
    @section('header-description' , __("in this window you can see all :title", ['title'=>__('catalogs')]))

    @section('hero-start')
        @can('catalog-create')
            <x-main::link-header :title="__('new :title',['title' =>__('catalog')])" :href="route('admin.catalogs.create')"/>
        @endcan
        @can('catalog-delete')
            <x-main::link-trash :route="route('admin.catalogs.trash.index')" count="{{$trashCount}}"/>
        @endcan

    @endsection

    @section('hero-end')
        <x-main::search/>
    @endsection

    <x-main::box>
        <x-main::table :header="['id'=>'#',__('featured image'),'title'=>__('title'),]">
            @if($catalogs->count())
                @foreach($catalogs as $catalog)
                    <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                        <td class="p-3">{{$catalogs->firstItem() + $loop->index}}</td>
                        <td class="p-3">
                            <img width="50" src="{{$catalog->featured_image}}"
                                 alt="{{__('featured image')}} {{$catalog->title}}" loading="lazy" decoding="async"
                                 fetchPriority="low">
                        </td>
                        <td class="p-3">{{$catalog->title}}</td>
                        <td class="p-3">
                            <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                @can('catalog-edit')
                                    <x-main::link-edit :route="route('admin.catalogs.edit' , $catalog)" title="{{$catalog->name}}"/>
                                @endcan
                                @can('catalog-delete')
                                    <x-main::link-delete :route="route('admin.catalogs.destroy' , $catalog)" title="{{$catalog->name}}"/>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="8" class="p-3">
                        <p class="text-center">
                            {{__('no item has been found')}}
                        </p>
                    </td>
                </tr>
            @endif
            @if($catalogs?->links())
                <x-slot:foot>
                    <tr>
                        <td colspan="8" class="p-3">
                            {{$catalogs->appends($_GET)->links()}}
                        </td>
                    </tr>
                </x-slot:foot>
            @endif
        </x-main::table>
    </x-main::box>
</x-main::admin-layout>
