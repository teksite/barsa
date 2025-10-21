<x-lareon::admin-list-layout>
    @section('title', __(':title list',['title'=>__('software')]) . " ($solution->title)")
    @section('description', __('each software is designed to address a specific need and can be applied across various scenario'))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.system.solutions.software.create',$solution)" :title="__('create a new one')" color="create" can="admin.software.create"/>
{{--        <x-lareon::link.trash :count="$count" :href="route('admin.system.software.trash.index')" :title="__('trash :title',['title'=>__('pages')])" color="create" can="admin.software.create"/>--}}
    @endsection
    @section('header.end')
        <x-lareon::link.btn-outline :href="route('admin.system.solutions.index')" :title="__('all :title',['title'=>__('solutions')])" color="index"/>
    @parent
        {{--        <x-lareon::link.trash :count="$count" :href="route('admin.system.software.trash.index')" :title="__('trash :title',['title'=>__('pages')])" color="create" can="admin.software.create"/>--}}
    @endsection
    @section('list')
        <x-lareon::box>
            <x-lareon::table :headers="['id'=>'#',__('image'),'title'=>__('title'),'publish_status'=>__('publish status'),'published_at'=>__('published at'),]">
                @if(count($software))
                    @foreach($software as $key=>$soft)
                        <tr>
                            <td class="p-3">{{$software->firstItem() + $key}}</td>
                            <td class="p-3"><img src="{{$soft->featured_image}}" alt="{{$soft->title}}" width="90" height="60" loading="lazy" decoding="async" fetchpriority="low"></td>
                            <td>{{$soft->title}}</td>
                            <td>{{__($soft->publish_status->getName())}}</td>
                            <td>{{dateAdapter($soft->published_at ?? $soft->created_at) ?? '-'}}</td>
                            <td>
                                <div class="action">
                                    <x-lareon::link.show :href="$soft->path()"/>
                                    <x-lareon::link.edit :href="route('admin.system.solutions.software.edit' , [$solution,$soft])" can="admin.software.edit"/>
                                    <x-lareon::link.delete :href="route('admin.system.solutions.software.destroy' , [$solution,$soft])" can="admin.software.delete"/>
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
            {{$software->appends($_GET)->links()}}
        </x-lareon::box>
    @endsection

</x-lareon::admin-list-layout>
