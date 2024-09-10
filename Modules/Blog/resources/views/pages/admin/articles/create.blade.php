<x-main::admin-editor-layout>
    @section('title' , __('new :title',['title'=>__('article')]))))
    @section('formRoute',route('admin.articles.store'))
    @section('header-description' , __("in this window you create a new :title" , ["title"=>__('article')]))


    @section('hero-start-section')
        <x-main::link-header :title="__(':title list',['title'=>__('articles')])" :href="route('admin.articles.index')"/>
    @endsection
    @section('hero-end-section') @endsection

    @section('top')
        @include('main::layouts.admin.sections.title')
    @endsection

    @section('main')
        @include('main::layouts.admin.sections.text' ,['open'=>'true' , 'name'=>'excerpt','column'=>'excerpt','title'=>'excerpt',])
        @include('main::layouts.admin.sections.text-editor')
    @endsection


    @section('aside')
    @endsection

</x-main::admin-editor-layout>
