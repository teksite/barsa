<x-main::admin-layout>
    @section('title' , __(':title list',['title'=>__('episodes')]))
    @section('header-description' , __("in this window you can see all :title (:item)", ['title'=>__('episodes') ,'item'=>$course->title]))

    @section('hero-start')

        @can('course-edit')
            <x-main::link-header :title="__('new :title',['title'=>__('episode')])" :href="route('admin.courses.episodes.create',$course)"/>
        @endcan

        @can('course-delete')
{{--            <x-main::link-trash :route="route('admin.episodes.trash.index', $course)" :count="$trashCount"/>--}}
        @endcan

    @endsection

    @section('hero-end')
        <x-main::link-header :title="__(':title list',['title'=>__('courses')])" :href="route('admin.courses.create')"/>

        @can('course-edit')
            <x-main::link-header :title="__('edit :title',['title'=>__('course')])" :href="route('admin.courses.edit' ,$course)"/>
        @endcan
        <x-main::search/>
    @endsection

    <x-main::box>
        <x-main::table :header="['id'=>'#',__('featured image'),'title'=>__('title'),'chapter'=>__('chapter'),]">
            @if($episodes->count())
                @foreach($episodes as $episode)
                    <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                        <td class="p-3">{{$episodes->firstItem() + $loop->index}}</td>
                        <td class="p-3">
                            <img width="50" src="{{$episode->featured_image}}"
                                 alt="{{__('featured image')}} {{$episode->title}}" loading="lazy" decoding="async"
                                 fetchPriority="low">
                        </td>
                        <td class="p-3">{{$episode->title}}</td>
                        <td class="p-3 text-xs">
                            <span class="{{$episode->chapter->title ?: 'text-red-600 font-bold' }}">
                                {{$episode->chapter->title ?? "-"}}
                            </span>
                        </td>
                        <td class="p-3">
                            <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                <x-main::link-show :route="route('admin.courses.episodes.show' , [$course,$episode])" title="{{$episode->name}}"/>
                                @can('course-edit')
                                    <x-main::link-edit :route="route('admin.courses.episodes.edit' , [$course,$episode])" title="{{$episode->name}}"/>
                                @endcan
                                @can('course-delete')
                                    <x-main::link-delete :route="route('admin.courses.episodes.destroy' , [$course,$episode])" title="{{$episode->name}}"/>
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
            @if($episodes?->links())
                <x-slot:foot>
                    <tr>
                        <td colspan="8" class="p-3">
                            {{$episodes->appends($_GET)->links()}}
                        </td>
                    </tr>
                </x-slot:foot>
            @endif
        </x-main::table>
    </x-main::box>
</x-main::admin-layout>
