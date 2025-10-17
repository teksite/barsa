<x-lareon::admin-editor-layout type="update"  :instance="$attribute">
    @section('title', __('edit the :title',['title'=>__('attribute'). " ($attribute->title)"]))
    @section('description', __('in this window you can edit the :title' ,['title'=>__('attribute') . " ($attribute->title)"]))
    @section('formRoute', route('admin.customers.attributes.update', $attribute))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.customers.attributes.index')" :title="__('all :title',['title'=>__('attributes')])" color="index"/>
    @endsection
    @section('header.end')
        @parent
        <x-lareon::link.delete :href="route('admin.customers.attributes.destroy', $attribute)" can="admin.customer.attribute.delete"/>
    @endsection
    @section('form')
        <x-lareon::box>
            <x-lareon::sections.text :value="$attribute->title" :title="__('title')" name="title" :placeholder="__('enter a unique :title',['title'=>__('title')])" :required="true"/>
        </x-lareon::box>
    @endsection
</x-lareon::admin-editor-layout>
