<x-lareon::admin-list-layout>
    @section('title', __(':title list',['title'=>__('courses')]))
    @section('description', __('the course section contains the training programs offered on the platform and helps the user choose the right learning path'))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.academy.courses.create')" :title="__('create a new one')" color="create" can="admin.course.create"/>
        <x-lareon::link.trash :count="$count" :href="route('admin.academy.courses.trash.index')" :title="__('trash :title',['title'=>__('courses')])" color="create" can="admin.course.create"/>
    @endsection
    @section('list')
        <x-lareon::box>
            <x-lareon::table :headers="['id'=>'#',__('image'),'title'=>__('title'),'type'=>__('type'),'status'=>__('status'),'publish_status'=>__('publish status'),'published_at'=>__('published at'),]">
                @if(count($courses))
                    @foreach($courses as $key=>$course)
                        <tr>
                            <td class="p-3">{{$courses->firstItem() + $key}}</td>
                            <td class="p-3"><img src="{{$course->featured_image}}" alt="{{$course->title}}" width="90" height="60" loading="lazy" decoding="async" fetchpriority="low"></td>
                            <td>{{$course->title}}</td>
                            <td>{{__($course->type->getName())}}</td>
                            <td>{{__($course->is_completed ? 'completed' :'recording')}}</td>
                            <td>{{__($course->publish_status->getName())}}</td>
                            <td>{{dateAdapter($course->published_at ?? $course->created_at)}}</td>
                            <td>
                                <div class="action">
                                    <x-lareon::link.show :href="$course->path()"/>
                                    <x-lareon::link.sub :href="route('admin.academy.courses.episodes.index' , $course)" can="admin.course.read"/>
                                    <x-lareon::link.edit :href="route('admin.academy.courses.edit' , $course)" can="admin.course.edit"/>
                                    <x-lareon::link.delete :href="route('admin.academy.courses.destroy' , $course)" can="admin.course.delete"/>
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
            {{$courses->appends($_GET)->links()}}
        </x-lareon::box>
    @endsection

</x-lareon::admin-list-layout>
