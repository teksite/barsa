<x-main::admin-editor-layout>
    @section('title' , __('new :title',['title'=>__('catalog')]))
    @section('formRoute',route('admin.catalogs.store'))
    @section('header-description' , __("in this window you create a new :title" , ["title"=>__('catalog')]))
    @section('hero-start-section')
        <x-main::link.header :title="__('all :title',['title' =>__('catalogs')])" :href="route('admin.catalogs.index')"/>
    @endsection

    @section('main')
        @include('main::layouts.admin.sections.title')

        @include('main::layouts.admin.sections.text',['name'=>'excerpt' ,'column'=>'excerpt' ,'title'=>__('excerpt')])
        @include('main::layouts.admin.sections.file')
    @endsection
    @section('aside')
        @include('main::layouts.admin.sections.image',['open'=>'true', 'name'=>'featured_image', 'title'=>'featured_image', 'column'=>'featured_image'])
        @include('main::layouts.admin.sections.publish',['open'=>'false'])
    @endsection

</x-main::admin-editor-layout>
