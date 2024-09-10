<x-main::admin-editor-layout :instance="$attribute" method="PATCH">
    @section('title' , __('edit :title',['title'=>__('attribute')]))))
    @section('header-description' , __("in this window you can edit the :title (:item)", ['title'=>__('attribute') , 'item'=>$attribute->title]))

    @section('formRoute',route('admin.customers.attributes.update', $attribute))

    @section('hero-start-section')
        <x-main::link-header :title="__('new :title',['title' =>__('attributes')])" :href="route('admin.customers.attributes.create')"/>

    @can('customer-create')
            <x-main::link-header :title="__(':title list',['title' =>__('values')])" :href="route('admin.customers.attributes.values.index' ,$attribute)"/>
        @endcan
    @endsection
    @section('hero-end-section')
        @can('customer-delete')
            <x-main::link-delete :route="route('admin.customers.attributes.destroy' , $attribute)" title="{{$attribute->title}}"/>
        @endcan
    @endsection

    @section('top')
        @include('main::layouts.admin.sections.title',['instance'=>$attribute])
    @endsection



    @section('aside')

    @endsection

</x-main::admin-editor-layout>
