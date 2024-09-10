<x-main::admin-editor-layout>
    @section('title' , __('new :title',['title'=>__('page')]))))
    @section('formRoute',route('admin.pages.store'))
    @section('header-description' , __("in this window you create a new :title" , ["title"=>__('page')]))


    @section('hero-start-section')
        <x-main::link-header :title="__(':title list',['title'=>__('page')])" :href="route('admin.pages.index')"/>
    @endsection
    @section('hero-end-section') @endsection

    @section('top')
        @include('main::layouts.admin.sections.title')
        @include('main::layouts.admin.sections.slug')
    @endsection

    @section('main')
        @include('main::layouts.admin.sections.text-editor')
        @include('main::layouts.admin.sections.text' ,['open'=>'false' , 'name'=>'excerpt','column'=>'excerpt','title'=>'excerpt',])
        @include('main::layouts.admin.sections.seo')
    @endsection


    @section('aside')
        @include('main::layouts.admin.sections.image' ,['open'=>'true' , 'column'=>'featured_image','title'=>'featured image',])
        @include('main::layouts.admin.sections.image' ,['open'=>'true' , 'column'=>'banner','title'=>'banner','name'=>'banner'])

        @include('main::layouts.admin.sections.tag' ,['open'=>'true'])
        @include('main::layouts.admin.sections.template' ,['open'=>'true' , 'path'=>'resources/views/pages/pages/templates'])
        @include('main::layouts.admin.sections.publish-status' ,['open'=>'true'])


    @endsection

</x-main::admin-editor-layout>
