<x-main::admin-layout>
    @section('title' , __(':title list',['title'=>__('courses')]))
    @section('header-description' , __("in this window you can see all :title", ['title'=>__('courses')]))

    @section('hero-start')
        @can('course-create')
            <x-main::link-header :title="__('new :title',['title'=>__('course')])" :href="route('admin.courses.create')"/>
        @endcan
        @can('course-delete')
{{--            <x-main::link-trash :route="route('admin.courses.trash.index')" count="{{$trashCount}}"/>--}}
        @endcan
    @endsection

    @section('hero-end')
        <x-main::search/>
    @endsection

    <x-main::box>
        <x-main::table :header="['id'=>'#',__('featured image'),'title'=>__('title'),'mentor'=>__('mentor'),'group_id'=>__('group'),]">
            @if($courses->count())
                @foreach($courses as $course)
                    <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                        <td class="p-3">{{$courses->firstItem() + $loop->index}}</td>
                        <td class="p-3">
                            <img width="50" src="{{$course->featured_image}}"  fetchPriority="low"
                                 alt="{{__('featured image')}} {{$course->title}}" loading="lazy" decoding="async" >
                        </td>
                        <td class="p-3">{{$course->title}}</td>
                        <td class="p-3 text-xs">{{$course->mentor}}</td>
                        <td class="p-3 text-xs">
                            <span class="{{$course?->group?->title ?: 'text-red-600 font-bold' }}">
                                {{$course?->group?->title ?? "-"}}
                            </span>
                        </td>
                        <td class="p-3">
                            <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                <x-main::link-show :route="route('admin.courses.show' , $course)" title="{{$course->name}}"/>

                                <x-main::link-sub :route="route('admin.courses.episodes.index' , $course)" title="{{$course->name}}"/>

                                @can('course-edit')
                                    <x-main::link-edit :route="route('admin.courses.edit' , $course)" title="{{$course->name}}"/>
                                @endcan
                                @can('course-delete')
                                    <x-main::link-delete :route="route('admin.courses.destroy' , $course)" title="{{$course->name}}"/>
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
            @if($courses?->links())
                <x-slot:foot>
                    <tr>
                        <td colspan="8" class="p-3">
                            {{$courses->appends($_GET)->links()}}
                        </td>
                    </tr>
                </x-slot:foot>
            @endif
        </x-main::table>
    </x-main::box>
</x-main::admin-layout>
