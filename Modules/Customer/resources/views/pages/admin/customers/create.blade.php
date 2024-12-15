<x-main::admin-editor-layout>
    @section('title' , __('new :title',['title'=>__('customer')]))
    @section('formRoute',route('admin.customers.store'))
    @section('header-description' , __("in this window you create a new :title" , ["title"=>__('customer')]))
    @section('hero-start-section')
        <x-main::link.header :title="__('all :title',['title' =>__('customers')])" :href="route('admin.customers.index')"/>
    @endsection
    @section('hero-end-section')
    @endsection
    @section('top')
            @include('main::layouts.admin.sections.title')
            @include('main::layouts.admin.sections.slug')
            @include('customer::layouts.admin.sections.active')

    @endsection
    @section('main')
        @include('main::layouts.admin.sections.text',['name'=>'excerpt' ,'column'=>'excerpt' ,'title'=>__('excerpt')])
        @include('main::layouts.admin.sections.text-editor',['name'=>'body' ,'column'=>'body' ,'title'=>__('body')])
        @include('main::layouts.admin.sections.text',['name'=>'quote' ,'column'=>'quote' ,'title'=>__('quote')])
        @include('customer::layouts.admin.sections.attribute' ,['open'=>'true','title'=>__('attributes')])

        @include('main::layouts.admin.sections.seo')
    @endsection
    @section('aside')
        @include('main::layouts.admin.sections.image',['open'=>'true', 'name'=>'featured_image', 'title'=>'featured_image', 'column'=>'featured_image'])
        @include('main::layouts.admin.sections.image',['open'=>'true', 'name'=>'icon', 'title'=>'icon', 'column'=>'icon'])
        @include('main::layouts.admin.sections.video',['open'=>'true', 'name'=>'video', 'title'=>'video', 'column'=>'video'])
        @include('main::layouts.admin.sections.tags',['open'=>'false'])
    @endsection

</x-main::admin-editor-layout>
