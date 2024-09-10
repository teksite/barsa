<x-main::admin-editor-layout>
    @section('title' , __('new :title',['title'=>__('customer')]))))
    @section('formRoute',route('admin.customers.store'))
    @section('header-description' , __("in this window you create a new :title" , ["title"=>__('customer')]))

    @section('hero-start-section')
        <x-main::link-header :title="__(':title list',['title' =>__('customer')])" :href="route('admin.customers.index')"/>

    @endsection
    @section('hero-end-section') @endsection

    @section('top')
        @include('main::layouts.admin.sections.title')
        @include('main::layouts.admin.sections.slug')
        @include('customer::layouts.admin.sections.active')
    @endsection

    @section('main')
        @include('main::layouts.admin.sections.text-editor')
        @include('main::layouts.admin.sections.text' ,['open'=>'true' , 'name'=>'quote','column'=>'quote','title'=>'quote',])
        @include('customer::layouts.admin.sections.attribute' ,['open'=>'true','title'=>__('attributes')])

        @include('main::layouts.admin.sections.seo')
    @endsection


    @section('aside')

        @include('main::layouts.admin.sections.image' ,['open'=>'true' , 'column'=>'featured_image','title'=>'featured image',])
        @include('main::layouts.admin.sections.image' ,['open'=>'true' ,'name'=>'icon' ,'column'=>'icon','title'=>'icon image'])
        @include('customer::layouts.admin.sections.video' ,['open'=>'true'])
        @include('main::layouts.admin.sections.tag' ,['open'=>'true'])


    @endsection

</x-main::admin-editor-layout>
