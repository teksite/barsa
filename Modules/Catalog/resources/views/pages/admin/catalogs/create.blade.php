<x-main::admin-editor-layout>
    @section('title' , __('new :title',['title'=>__('catalog')]))))
    @section('formRoute',route('admin.catalogs.store'))
    @section('header-description' , __("in this window you create a new :title" , ["title"=>__('catalog')]))


    @section('hero-start-section')
        <x-main::link-header :title="__(':title list',['title' =>__('catalogs')])" :href="route('admin.catalogs.index')"/>

    @endsection
    @section('hero-end-section') @endsection

    @section('top')
        @include('main::layouts.admin.sections.title')
    @endsection

    @section('main')
        @include('main::layouts.admin.sections.text' ,['open'=>'true' , 'name'=>'excerpt','column'=>'excerpt','title'=>'excerpt',])
        @include('catalog::layouts.admin.sections.file' ,['open'=>'true'])

    @endsection


    @section('aside')
        @include('main::layouts.admin.sections.image' ,['open'=>'true' , 'column'=>'featured_image','title'=>'featured image',])
    @endsection

</x-main::admin-editor-layout>
