<x-main::admin-layout>
    @section('title' , __(':title list',['title'=>__('posts')]))
    @section('header-description' , __("in this window you can see all :title", ['title'=>__('posts')]))

    @section('hero-start')
        @can('post-create')
            <x-main::link-header :title="__('new :title',['title'=>__('post')])" :href="route('admin.posts.create')"/>
        @endcan
        @can('post-delete')
            <x-main::link-trash :route="route('admin.posts.trash.index')" count="{{$trashCount}}"/>
        @endcan

    @endsection

    @section('hero-end')
        <x-main::search/>
    @endsection

    <x-main::box>
        <x-main::table :header="['id'=>'#',__('featured image'),'title'=>__('title'),'author'=>__('author'),'published_at'=>__('published at'),]">
            @if($posts->count())
                @foreach($posts as $post)
                    <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                        <td class="p-3">{{$posts->firstItem() + $loop->index}}</td>
                        <td class="p-3">
                            <img width="50" src="{{$post->featured_image}}"
                                 alt="{{__('featured image')}} {{$post->title}}" loading="lazy" decoding="async"
                                 fetchPriority="low">
                        </td>
                        <td class="p-3">{{$post->title}}</td>
                        <td class="p-3 text-xs">{{$post->user->name}}</td>
                        <td class="p-3 text-xs">{{dateAdapter($post->published_at ?? $post->created_at) ?? '-'}}</td>
                        <td class="p-3">
                            <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                <x-main::link-show :route="route('admin.posts.show' , $post)" title="{{$post->name}}"/>
                                @can('post-edit')
                                    <x-main::link-edit :route="route('admin.posts.edit' , $post)" title="{{$post->name}}"/>
                                @endcan
                                @can('post-delete')
                                    <x-main::link-delete :route="route('admin.posts.destroy' , $post)" title="{{$post->name}}"/>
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
            @if($posts?->links())
                <x-slot:foot>
                    <tr>
                        <td colspan="8" class="p-3">
                            {{$posts->appends($_GET)->links()}}
                        </td>
                    </tr>
                </x-slot:foot>
            @endif
        </x-main::table>
    </x-main::box>
</x-main::admin-layout>
