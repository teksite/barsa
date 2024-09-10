<x-main::admin-layout>
    @section('title' , __(':title list',['title'=>__('articles')]))
    @section('header-description' , __("in this window you can see all :title", ['title'=>__('articles')]))

    @section('hero-start')
        @can('post-create')
            <x-main::link-header :title="__('new :title',['title'=>__('article')])" :href="route('admin.articles.create')"/>
        @endcan
        @can('post-delete')
            <x-main::link-trash :route="route('admin.articles.trash.index')" count="{{$trashCount}}"/>
        @endcan

    @endsection

    @section('hero-end')
        <x-main::search/>
    @endsection

    <x-main::box>
        <x-main::table :header="['id'=>'#','title'=>__('title'),]">
            @if($articles->count())
                @foreach($articles as $article)
                    <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                        <td class="p-3">{{$articles->firstItem() + $loop->index}}</td>
                        <td class="p-3">{{$article->title}}</td>
                        <td class="p-3">
                            <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                <x-main::link-show :route="route('admin.articles.show' , $article)" title="{{$article->title}}"/>

                                @can('post-edit')
                                    <x-main::link-edit :route="route('admin.articles.edit' , $article)" title="{{$article->title}}"/>
                                @endcan
                                @can('post-delete')
                                    <x-main::link-delete :route="route('admin.articles.destroy' , $article)" title="{{$article->title}}"/>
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
            @if($articles?->links())
                <x-slot:foot>
                    <tr>
                        <td colspan="8" class="p-3">
                            {{$articles->appends($_GET)->links()}}
                        </td>
                    </tr>
                </x-slot:foot>
            @endif
        </x-main::table>
    </x-main::box>
</x-main::admin-layout>
