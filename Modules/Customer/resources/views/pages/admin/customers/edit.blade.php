<x-main::admin-editor-layout :instance="$customer" method="PATCH">
    @section('title',__('edit :title',['title'=>__('customer')]))
    @section('header-description',__('in this window you can see and edit the :title (:item)',['title'=>__('customer'),'item'=>$customer->title]))
    @section('formRoute',route('admin.customers.update', $customer))
    @section('hero-start-section')
        <x-main::link.header :href="route('admin.customers.index')" :title="__('all :title',['title'=>__('customers')])" />
        @can('customer-create')
            <x-main::link.header :href="route('admin.customers.create')" :title="__('new :title',['title'=>__('customer')])" />
        @endcan
    @endsection
    @section('hero-end-section')
        @can('customer-delete')
            <x-main::link.delete :route="route('admin.customers.destroy' , $customer)" title="{{$customer->title}}"/>
        @endcan
    @endsection
    @section('top')
        @include('main::layouts.admin.sections.title',['instance'=>$customer])
        @include('main::layouts.admin.sections.slug',['instance'=>$customer])
        @include('customer::layouts.admin.sections.active',['instance'=>$customer])
    @endsection
    @section('main')
        @include('main::layouts.admin.sections.text',['name'=>'excerpt' ,'column'=>'excerpt' ,'title'=>__('excerpt') ,'instance'=>$customer])
        @include('main::layouts.admin.sections.text-editor',['name'=>'body' ,'column'=>'body' ,'title'=>__('body') , 'instance'=>$customer])
        @include('main::layouts.admin.sections.text',['name'=>'quote' ,'column'=>'quote' ,'title'=>__('quote'), 'instance'=>$customer])
        @include('customer::layouts.admin.sections.attribute' ,['open'=>'true','title'=>__('attributes') , 'instance'=>$customer])

        @include('main::layouts.admin.sections.seo',['instance'=>$customer])
    @endsection
    @section('aside')
        @include('main::layouts.admin.sections.image',['open'=>'true', 'name'=>'featured_image', 'title'=>'featured_image', 'column'=>'featured_image','instance'=>$customer])
        @include('main::layouts.admin.sections.image',['open'=>'true', 'name'=>'icon', 'title'=>'icon', 'column'=>'icon','instance'=>$customer])
        @include('main::layouts.admin.sections.video',['open'=>'true', 'name'=>'video', 'title'=>'video', 'column'=>'video','instance'=>$customer])
        @include('main::layouts.admin.sections.tags',['open'=>'false','instance'=>$customer])
    @endsection

</x-main::admin-editor-layout>
