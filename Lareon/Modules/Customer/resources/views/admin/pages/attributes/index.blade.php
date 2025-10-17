<x-lareon::admin-entry-layout>
    @section('title', __(':title list',['title'=>__('attributes')]))
    @section('formRoute', route('admin.customers.attributes.store'))
    @section('description', __('this section categorizes customers by their properties to help the user recognize the diversity of users'))
    @can('admin.customer.attribute.create')
        @section('form')
            <x-lareon::sections.text :title="__('title')" name="title" :placeholder="__('enter a unique :title' ,['title'=>__('title')])" :required="true"/>
        @endsection
    @endcan
    @section('list')
        <x-lareon::box>
            <x-lareon::table :headers="['id'=>'#','title'=>__('title') ,]">
                @foreach($attributes as $key=>$attribute)
                    <tr>
                        <td class="p-3">{{$attributes->firstItem() + $key}}</td>
                        <td>{{$attribute->title}}</td>
                        <td>
                            <div class="action">
                                <x-lareon::link.sub :href="route('admin.customers.attributes.values.index' , $attribute)" can="admin.customer.attribute.read"/>
                                <x-lareon::link.edit :href="route('admin.customers.attributes.edit' , $attribute)" can="admin.customer.attribute.edit"/>
                                <x-lareon::link.delete :href="route('admin.customers.attributes.destroy' , $attribute)" can="admin.customer.attribute.delete"/>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-lareon::table>
            {{$attributes->appends($_GET)->links()}}

        </x-lareon::box>
    @endsection

</x-lareon::admin-entry-layout>
