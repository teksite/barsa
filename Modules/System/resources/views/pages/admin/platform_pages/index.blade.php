<x-main::admin-layout>
    @section('title' , __(':title list',['title'=>__('pages')]))
    @section('header-description' , __("in this window you can see all :title", ['title'=>__('pages')]))

    @section('hero-start')
        @can('page-create')
            <x-main::link-header :title="__('new :title',['title' =>__('page')])" :href="route('admin.platforms.platformPages.create')"/>
        @endcan

    @endsection

    @section('hero-end')
        <x-main::search/>
    @endsection

    <x-main::box>
        <x-main::table :header="['#',__('featured image'),__('title'),]">
            @if($pages->count())
                @foreach($pages as $page)
                    <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                        <td class="p-3">{{$pages->firstItem() + $loop->index}}</td>
                        <td class="p-3">
                            <img width="50" src="{{$page->featured_image}}" alt="{{__('featured image')}} {{$page->title}}" loading="lazy" decoding="async" fetchPriority="low">
                        </td>
                        <td class="p-3">{{$page->title}}</td>
                        <td class="p-3">
                            <div class="flex items-center justify-end invisible group-hover:visible gap-3">

                                <x-main::link-show :route="route('admin.platforms.platformPages.show' , $page)" title="{{$page->name}}"/>

                            @can('page-edit')
                                    <x-main::link-edit :route="route('admin.platforms.platformPages.edit' , $page)" title="{{$page->name}}"/>
                                @endcan

                                @can('page-delete')
                                <x-main::link-delete :route="route('admin.platforms.platformPages.destroy' , $page)" title="{{$page->name}}"/>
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
            @if($pages?->links())
                <x-slot:foot>
                    <tr>
                        <td colspan="4" class="p-3">
                            {{$pages->appends($_GET)->links()}}
                        </td>
                    </tr>
                </x-slot:foot>
            @endif
        </x-main::table>
    </x-main::box>
</x-main::admin-layout>
