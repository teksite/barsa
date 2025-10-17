<x-lareon::admin-entry-layout>
    @section('title', __(':title list',['title'=>__('values')]) . "($attribute->title) ")
    @section('formRoute', route('admin.customers.attributes.values.store',$attribute))
    @section('description', __('each property includes multiple value options depending on the customer type'))
    @can('admin.customer.attribute.create')
        @section('form')
            <x-lareon::sections.text :title="__('value')" name="value" :placeholder="__('enter a unique :title' ,['title'=>__('value')])" :required="true"/>
        @endsection
    @endcan
    @section('list')
        <x-lareon::box>
            <x-lareon::table :headers="['id'=>'#','value'=>__('value') ,]">
                @foreach($values as $key=>$value)
                    <tr>
                        <td class="p-3">{{$values->firstItem() + $key}}</td>
                        <td>{{$value->value}}</td>
                        <td>
                            <div class="action">
                                <x-lareon::link.edit :href="route('admin.customers.attributes.values.edit' , [$attribute , $value])" can="admin.customer.attribute.edit"/>
                                <x-lareon::link.delete :href="route('admin.customers.attributes.values.destroy' , [$attribute , $value])" can="admin.customer.attribute.delete"/>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-lareon::table>
            {{$values->appends($_GET)->links()}}

        </x-lareon::box>
    @endsection

</x-lareon::admin-entry-layout>
