<x-main::admin-editor-layout>
    @section('title' , __('new :title',['title'=>__('category')]))
    @section('formRoute',route('admin.documentaries.categories.store'))
    @section('header-description' , __("in this window you create a new :title" , ["title"=>__('category')]))


    @section('hero-start-section')
        <x-main::link.header :title="__(':title list',['title'=>__('categories')])" :href="route('admin.documentaries.categories.index')"/>
    @endsection
    @section('hero-end-section') @endsection

    @section('top')
        @include('main::layouts.admin.sections.title')
    @endsection

    @section('main')
        @include('documentary::layouts.admin.sections.categories-creation' ,['open'=>'true' ,'title'=>'parent'])
    @endsection

</x-main::admin-editor-layout>
