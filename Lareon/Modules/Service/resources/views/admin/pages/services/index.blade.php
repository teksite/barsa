<x-lareon::admin-list-layout>
    @section('title', __(':title list',['title'=>__('service')]))
    @section('description', __('Services are pages where you can showcase your offerings to others'))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.services.create')" :title="__('create a new one')" color="create" can="admin.page.create"/>
        <x-lareon::link.trash :count="$count" :href="route('admin.services.trash.index')" :title="__('trash :title',['title'=>__('posts')])" color="create" can="admin.service.delete"/>

    @endsection
    @section('list')
        <x-lareon::box>
            <x-lareon::table :headers="['id'=>'#',__('image'),'title'=>__('title'),'created_at'=>__('created at'),]">
                @if(count($services))
                    @foreach($services as $key=>$service)
                        <tr>
                            <td class="p-3">{{$services->firstItem() + $key}}</td>
                            <td class="p-3"><img src="{{$service->featured_image}}" alt="{{$service->title}}" width="90" height="60" loading="lazy" decoding="async" fetchpriority="low"></td>
                            <td>{{$service->title}}{!! $service->label ? '<span class="text-xs text-teal-600">('.$service->label.')</span>' : ''!!}</td>
                            <td>{{dateAdapter($service->created_at)}}</td>
                            <td>
                                <div class="action">
                                    <x-lareon::link.show :href="$service->path()"/>
                                    <x-lareon::link.edit :href="route('admin.services.edit' , $service)" can="admin.page.edit"/>
                                    <x-lareon::link.delete :href="route('admin.services.destroy' , $service)" can="admin.page.delete"/>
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
            {{$services->appends($_GET)->links()}}
        </x-lareon::box>
    @endsection

</x-lareon::admin-list-layout>
