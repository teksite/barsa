<x-main::admin-editor-layout :instance="$customer" method="PATCH">
    @section('title' , __('edit :title',['title'=>__('customer')]))))
    @section('header-description' , __("in this window you can edit the :title (:item)", ['title'=>__('customer') , 'item'=>$customer->title]))

    @section('formRoute',route('admin.customers.update', $customer))

    @section('hero-start-section')
        <x-main::link-header :title="__(':title list',['title' =>__('customer')])"
                             :href="route('admin.customers.index')"/>
        @can('customer-create')
            <x-main::link-header :title="__('new :title',['title' =>__('customer')])" :href="route('admin.customers.create')"/>
        @endcan
    @endsection
    @section('hero-end-section')
        @can('customer-delete')
            <x-main::link-delete :route="route('admin.customers.destroy' , $customer)" title="{{$customer->title}}"/>
        @endcan
    @endsection

    @section('top')
        @include('main::layouts.admin.sections.title',['instance'=>$customer])
        @include('main::layouts.admin.sections.slug',['instance'=>$customer])
        @include('customer::layouts.admin.sections.active',['instance'=>$customer])

    @endsection

    @section('main')
        @include('main::layouts.admin.sections.text-editor',['instance'=>$customer])
        @include('main::layouts.admin.sections.text' ,['open'=>'true' , 'name'=>'quote','column'=>'quote','title'=>'quote','instance'=>$customer])
        @include('customer::layouts.admin.sections.attribute' ,['instance'=>$customer,'open'=>'true','title'=>__('attributes')])

        @include('main::layouts.admin.sections.seo' ,['instance'=>$customer])

    @endsection


    @section('aside')
        @include('main::layouts.admin.sections.image' ,['open'=>'true' , 'column'=>'featured_image','title'=>'featured image','instance'=>$customer])
        @include('main::layouts.admin.sections.image' ,['open'=>'true' ,'name'=>'icon' ,'column'=>'icon','title'=>'icon image','instance'=>$customer])
        @include('customer::layouts.admin.sections.video' ,['open'=>'true','instance'=>$customer])
        @include('main::layouts.admin.sections.tag' ,['open'=>'true' , 'title'=>'tags','instance'=>$customer])

    @endsection


    @section('aside')

    @endsection

</x-main::admin-editor-layout>
