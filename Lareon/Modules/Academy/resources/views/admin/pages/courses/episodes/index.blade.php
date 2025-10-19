<x-lareon::admin-list-layout>
    @section('title', __(':title list',['title'=>__('episodes')]) ." ($course->title)")
    @section('description', __('each course consists of multiple components such as learning content, progress steps, and evaluations, allowing the user to follow the training step by step'))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.academy.courses.episodes.create',$course)" :title="__('create a new one')" color="create" can="admin.course.create"/>
    @endsection
    @section('header.end')
        <x-lareon::link.btn-outline :href="route('admin.academy.courses.index')" :title="__('all :title',['title'=>__('courses')])" color="index"/>
        <x-lareon::link.btn-outline :href="route('admin.academy.courses.edit',$course)" :title="__('edit the :title',['title'=>__('course')])" color="info"/>
        @parent
    @endsection
    @section('list')
        <x-lareon::box>
            <x-lareon::table :headers="['id'=>'#',__('image'),'title'=>__('title'),'type'=>__('type'),'publish_status'=>__('publish status'),'published_at'=>__('published at'),]">
                @if(count($episodes))
                    @foreach($episodes as $key=>$episode)
                        <tr>
                            <td class="p-3">{{$episodes->firstItem() + $key}}</td>
                            <td class="p-3"><img src="{{$episode->featured_image}}" alt="{{$episode->title}}" width="90" height="60" loading="lazy" decoding="async" fetchpriority="low"></td>
                            <td>{{$episode->title}}</td>
                            <td>{{__($episode->type->getName())}}</td>
                            <td>{{__($episode->publish_status->getName())}}</td>
                            <td>{{dateAdapter($episode->published_at ?? $episode->created_at)}}</td>
                            <td>
                                <div class="action">
                                    <x-lareon::link.show :href="$episode->path()"/>
                                    <x-lareon::link.edit :href="route('admin.academy.courses.episodes.edit' , [$course ,$episode])" can="admin.course.edit"/>
                                    <x-lareon::link.delete :href="route('admin.academy.courses.episodes.destroy' , [$course ,$episode])" can="admin.course.delete"/>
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
            {{$episodes->appends($_GET)->links()}}
        </x-lareon::box>
    @endsection

</x-lareon::admin-list-layout>
