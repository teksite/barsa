<x-lareon::admin-list-layout>
    @section('title', __(':title list',['title'=>__('solutions')]))
    @section('description', __('the solution section includes software tools designed to manage and optimize various organizational processes'))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.system.solutions.create')" :title="__('create a new one')" color="create" can="admin.software.create"/>
{{--        <x-lareon::link.trash :count="$count" :href="route('admin.system.solutions.trash.index')" :title="__('trash :title',['title'=>__('pages')])" color="create" can="admin.software.create"/>--}}
    @endsection
    @section('list')
        <x-lareon::box>
            <x-lareon::table :headers="['id'=>'#',__('image'),'title'=>__('title'),'publish_status'=>__('publish status'),'published_at'=>__('published at'),]">
                @if(count($solutions))
                    @foreach($solutions as $key=>$solution)
                        <tr>
                            <td class="p-3">{{$solutions->firstItem() + $key}}</td>
                            <td class="p-3"><img src="{{$solution->featured_image}}" alt="{{$solution->title}}" width="90" height="60" loading="lazy" decoding="async" fetchpriority="low"></td>
                            <td>{{$solution->title}}</td>
                            <td>{{__($solution->publish_status->getName())}}</td>
                            <td>{{dateAdapter($solution->published_at ?? $solution->created_at) ?? '-'}}</td>
                            <td>
                                <div class="action">
                                    <x-lareon::link.show :href="$solution->path()"/>
                                    <x-lareon::link.sub :href="route('admin.system.solutions.software.index' , $solution)" can="admin.software.read"/>
                                    <x-lareon::link.branch :href="route('admin.system.solutions.groups.index' , $solution)" can="admin.software.read"/>
                                    <x-lareon::link.edit :href="route('admin.system.solutions.edit' , $solution)" can="admin.software.edit"/>
                                    <x-lareon::link.delete :href="route('admin.system.solutions.destroy' , $solution)" can="admin.software.delete"/>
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
            {{$solutions->appends($_GET)->links()}}
        </x-lareon::box>
    @endsection

</x-lareon::admin-list-layout>
