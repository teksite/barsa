<x-lareon::admin-list-layout>
    @section('title', __(':title list',['title'=>__('testimonial')]))
    @section('description', __('Services are pages where you can showcase your offerings to others'))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.testimonials.create')" :title="__('create a new one')" color="create" can="admin.page.create"/>
    @endsection
    @section('list')
        <x-lareon::box>
            <x-lareon::table :headers="['id'=>'#',__('image'),'name'=>__('name') ,'gender'=>__('gender') ,'created_at'=>__('created at'),]">
                @if(count($testimonials))
                    @foreach($testimonials as $key=>$testimonial)
                        <tr>
                            <td class="p-3">{{$testimonials->firstItem() + $key}}</td>
                            <td class="p-3"><img src="{{$testimonial->featured_image}}" alt="{{$testimonial->name}}" width="90" height="60" loading="lazy" decoding="async" fetchpriority="low"></td>
                            <td>{{$testimonial->name}}</td>
                            <td>{{$testimonial->gender}}</td>
                            <td>{{dateAdapter($testimonial->created_at)}}</td>
                            <td>
                                <div class="action">
                                    <x-lareon::link.edit :href="route('admin.testimonials.edit' , $testimonial)" can="admin.page.edit"/>
                                    <x-lareon::link.delete :href="route('admin.testimonials.destroy' , $testimonial)" can="admin.page.delete"/>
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
            {{$testimonials->appends($_GET)->links()}}
        </x-lareon::box>
    @endsection

</x-lareon::admin-list-layout>
