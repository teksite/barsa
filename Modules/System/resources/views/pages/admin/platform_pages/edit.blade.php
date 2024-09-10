<x-main::admin-editor-layout :instance="$page" method="PATCH">
    @section('title' , __('edit :title',['title'=>__('page')]))
    @section('header-description' , __("in this window you can edit the :title (:item)", ['title'=>__('page') , 'item'=>$page->title]))

    @section('formRoute',route('admin.platforms.platformPages.update', $page))

    @section('hero-start-section')
        <x-main::link-header :title="__(':title list',['title' =>__('pages')])"
                             :href="route('admin.platforms.platformPages.index')"/>

        @can('page-create')
            <x-main::link-header :title="__('new :title',['title' =>__('page')])"
                                 :href="route('admin.platforms.platformPages.create')"/>
        @endcan
    @endsection
    @section('hero-end-section')
        @can('page-delete')
            <x-main::link-delete :route="route('admin.platforms.platformPages.destroy' , $page)"
                                 title="{{$page->name}}"/>
        @endcan
    @endsection

    @section('top')
        @include('main::layouts.admin.sections.title',['instance'=>$page])
        @include('main::layouts.admin.sections.slug',['instance'=>$page])
    @endsection

    @section('main')
        @include('main::layouts.admin.sections.text-editor' ,['open'=>'true' , 'name'=>'introduction','column'=>'introduction','title'=>'introduction','instance'=>$page])

        @include('main::layouts.admin.sections.text-editor',['instance'=>$page])
        @include('main::layouts.admin.sections.text' ,['open'=>'false' , 'name'=>'excerpt','column'=>'excerpt','title'=>'excerpt','instance'=>$page])
        <div class="meta_data space-y-6" id="metaData">
            @if($page->template=='overview')
                @include('system::layouts.admin.sections.benefits' ,['open'=>'false','instance'=>$page])
            @elseif($page->template == 'plugins')
                @include('system::layouts.admin.sections.plugin' ,['open'=>'false','instance'=>$page])
            @endif
        </div>
        @include('system::layouts.admin.sections.faq' ,['open'=>'false','instance'=>$page])

        @include('main::layouts.admin.sections.seo',['instance'=>$page])

    @endsection


    @section('aside')
        @include('main::layouts.admin.sections.image' ,['open'=>'true' , 'column'=>'featured_image','title'=>'featured image','instance'=>$page])
        @include('main::layouts.admin.sections.image' ,['open'=>'true' , 'name'=>'banner', 'column'=>'banner','title'=>'banner','instance'=>$page])

        @include('main::layouts.admin.sections.tag' ,['open'=>'true' , 'title'=>'tags','instance'=>$page])
        @include('main::layouts.admin.sections.template' ,['open'=>'true' , 'path'=>'resources/views/pages/systems/platform_pages/templates','instance'=>$page])
        @include('main::layouts.admin.sections.publish-status' ,['open'=>'true' , 'title'=>__('status'),'instance'=>$page])
    @endsection


</x-main::admin-editor-layout>
