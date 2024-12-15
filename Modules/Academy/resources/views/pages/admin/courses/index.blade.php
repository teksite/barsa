<x-main::admin-list-layout>
    @section('title' , __(':title list',['title'=>__('courses')]))
    @section('header-description' , __("in this window you can see all :title", ['title'=>__('courses')]))

    @section('hero-start-section')
        @can('course-create')
            <x-main::link.header :title="__('new :title',['title' =>__('course')])" :href="route('admin.academy.courses.create')"/>
        @endcan
        @can('course-delete')
            <x-main::link.trash :route="route('admin.academy.courses.trash.index')" count="{{$trashCount}}"/>
        @endcan
    @endsection
    @section('hero-end-section')
        <x-main::search/>
    @endsection
    @section('main')
        <x-main::box>
            <x-main::table :header="['id'=>'#','image' ,'title'=>'title' ,'status'=>'status','created_at'=>'created at',]">
                @if($courses->count())
                    @foreach($courses as $key=>$course)
                        <tr class="group hover:bg-slate-100">
                            <td class="p-3">{{$courses->firstItem() + $key}}</td>
                            <td class="p-3"><img src="{{$course->featured_image}}" alt="{{$course->title}}" width="150" height="50"></td>
                            <td class="p-3">{{$course->title}}</td>
                            <td class="p-3">{{__($course->status->value)}}</td>
                            <td class="p-3">{{$course->created_at}}</td>
                            <td class="p-3">
                                <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                    <x-main::link.show :route="route('admin.academy.courses.show' , $course)" title="{{$course->title}}"/>
                                    <x-main::link.sub :route="route('admin.academy.courses.episodes.index' , $course)" title="{{$course->title}}"/>
                                    @can('course-edit')
                                        <x-main::link.edit :route="route('admin.academy.courses.edit' , $course)" title="{{$course->title}}"/>
                                    @endcan

                                    @can('course-delete')
                                        <x-main::link.delete :route="route('admin.academy.courses.destroy' , $course)" title="{{$course->title}}"/>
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
                @if($courses?->links())
                    <x-slot:foot>
                        <tr>
                            <td colspan="6" class="p-3">
                                {{$courses->appends($_GET)->links()}}
                            </td>
                        </tr>
                    </x-slot:foot>
                @endif
            </x-main::table>
        </x-main::box>
    @endsection

</x-main::admin-list-layout>

