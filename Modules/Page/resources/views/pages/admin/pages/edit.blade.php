<x-main::admin-editor-layout :instance="$page" method="PATCH">
    @section('title' , __('edit :title',['title'=>__('page')]))))
    @section('header-description' , __("in this window you can edit the :title (:item)", ['title'=>__('page') , 'item'=>$page->title]))

    @section('formRoute',route('admin.pages.update', $page))

    @section('hero-start-section')
        <x-main::link-header :title="__(':title list',['title'=>__('page')])" :href="route('admin.pages.index')"/>

    @can('page-create')
            <x-main::link-header :title="__('new :title',['title'=>__('page')])" :href="route('admin.pages.create')"/>
        @endcan
    @endsection
    @section('hero-end-section')
        @can('page-delete')
            <x-main::link-delete :route="route('admin.pages.destroy' , $page)" title="{{$page->name}}"/>
        @endcan
    @endsection

    @section('top')
        @include('main::layouts.admin.sections.title',['instance'=>$page])
        @include('main::layouts.admin.sections.slug',['instance'=>$page])
    @endsection

    @section('main')
        @include('main::layouts.admin.sections.text' ,['open'=>'false' , 'name'=>'excerpt','column'=>'excerpt','title'=>'excerpt','instance'=>$page])
        @include('main::layouts.admin.sections.text-editor',['instance'=>$page])

        @if($page->template =='register')
            @include('theme::layouts.admin.sections.dynamic-table',['instance'=>$page])
            @include('theme::layouts.admin.sections.persons',['instance'=>$page])
            @include('theme::layouts.admin.sections.items',['instance'=>$page])
        @endif
        @include('main::layouts.admin.sections.seo',['instance'=>$page])
    @endsection


    @section('aside')
        @include('main::layouts.admin.sections.image' ,['open'=>'true' , 'column'=>'featured_image','title'=>'featured image','instance'=>$page])
        @include('main::layouts.admin.sections.image' ,['open'=>'true' , 'column'=>'banner','title'=>'banner','name'=>'banner','instance'=>$page])

        @include('main::layouts.admin.sections.tag' ,['open'=>'true','instance'=>$page])
        @include('main::layouts.admin.sections.template' ,['open'=>'true' , 'path'=>'resources/views/pages/pages/templates','instance'=>$page])
        @if($page->template =='register')
            @include('theme::layouts.admin.sections.activation',['instance'=>$page])
        @endif
        @include('main::layouts.admin.sections.publish-status' ,['open'=>'true','instance'=>$page])


    @endsection


    @section('aside')

    @endsection

</x-main::admin-editor-layout>
