<x-admin-layout>
    @section('title' , __(':title list',['title'=>__('pages')]))
    @section('header-description' , __("in this window you can see all :title", ['title'=>__('pages')]))

    @section('hero-start')
        @can('page-create')
        <a href="{{route('admin.platforms.platformPages.create')}}" class="regular">
            {{__('new :title' ,['title'=>__('page')])}}
        </a>
        @endcan

    @endsection

    @section('hero-end')
        <x-main::search/>
    @endsection

    <x-main::box>
        <x-main::table :header="['#',__('featured image'),__('title'),]">
            @if($platformPages->count())
                @foreach($platformPages as $platformPage)
                    <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                        <td class="p-3">{{$platformPages->firstItem() + $loop->index}}</td>
                        <td class="p-3">
                            <img width="50" src="{{$platformPage->featured_image}}" alt="{{__('featured image')}} {{$platformPage->title}}" loading="lazy" decoding="async" fetchPriority="low">
                        </td>
                        <td class="p-3">{{$platformPage->title}}</td>
                        <td class="p-3">
                            <div class="flex items-center justify-end invisible group-hover:visible gap-3">

                                <x-main::link-show :route="route('admin.platforms.platformPages.show' , $platformPage)" title="{{$platformPage->name}}"/>

                            @can('page-edit')
                                    <x-main::link-edit :route="route('admin.platforms.platformPages.edit' , $platformPage)" title="{{$platformPage->name}}"/>
                                @endcan

                                @can('page-delete')
                                <x-main::link-delete :route="route('admin.platforms.platformPages.destroy' , $platformPage)" title="{{$platformPage->name}}"/>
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
            @if($platformPages?->links())
                <x-slot:foot>
                    <tr>
                        <td colspan="4" class="p-3">
                            {{$platformPages->appends($_GET)->links()}}
                        </td>
                    </tr>
                </x-slot:foot>
            @endif
        </x-main::table>
    </x-main::box>
</x-admin-layout>
