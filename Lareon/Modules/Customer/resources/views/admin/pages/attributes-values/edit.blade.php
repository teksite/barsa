<x-lareon::admin-editor-layout type="update"  :instance="$value">
    @section('title', __('edit the :title',['title'=>__('value'). " ($attribute->title)"]))
    @section('description', __('in this window you can edit the :title' ,['title'=>__('value') . " ($value->value)"]))
    @section('formRoute', route('admin.customers.attributes.values.update', [$attribute , $value]))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.customers.attributes.index')" :title="__('all :title',['title'=>__('values')])" color="index"/>
    @endsection
    @section('header.end')
        @parent
        <x-lareon::link.delete :href="route('admin.customers.attributes.values.destroy', [$attribute , $value])" can="admin.customer.attribute.delete"/>
    @endsection
    @section('form')
        <x-lareon::box>
            <x-lareon::sections.text :value="$value->value" :title="__('value')" name="value" :placeholder="__('enter a unique :title',['title'=>__('value')])" :required="true"/>
        </x-lareon::box>
    @endsection
</x-lareon::admin-editor-layout>
