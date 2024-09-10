<x-admin-editor-layout :instance="$platformPage" method="PATCH">
    @section('title' , __('edit :title',['title'=>__('page')]))))
    @section('header-description' , __("in this window you can edit the :title (:item)", ['title'=>__('page') , 'item'=>$platformPage->title]))

    @section('formRoute',route('admin.platforms.platformPages.update', $platformPage))

    @section('hero-start-section')
        <a href="{{route('admin.platforms.platformPages.index')}}" class="regular">
            {{__('all')}}
        </a>
        @can('page-create')
            <a href="{{route('admin.platforms.platformPages.create')}}" class="regular">
                {{__('new :title',['title'=>__('page')])}}
            </a>
        @endcan
    @endsection
    @section('hero-end-section')
        @can('page-delete')
            <x-main::link-delete :route="route('admin.platforms.platformPages.destroy' , $platformPage)" title="{{$platformPage->name}}"/>
        @endcan
    @endsection

    @section('top')
        @include('main::layouts.admin.layouts.sections.title',['instance'=>$platformPage])
        @include('main::layouts.admin.layouts.sections.slug',['instance'=>$platformPage])
    @endsection

    @section('main')
        @include('main::layouts.admin.layouts.sections.text-editor',['instance'=>$platformPage])
        @include('main::layouts.admin.layouts.sections.text' ,['open'=>'false' , 'name'=>'excerpt','column'=>'excerpt','title'=>'excerpt','instance'=>$platformPage])
        @include('main::layouts.admin.layouts.sections.seo',['instance'=>$platformPage])

    @endsection


    @section('aside')
        @include('main::layouts.admin.layouts.sections.image' ,['open'=>'true' , 'column'=>'featured_image','title'=>'featured image','instance'=>$platformPage])
        @include('main::layouts.admin.layouts.sections.image' ,['open'=>'true' , 'column'=>'banner','title'=>'banner','instance'=>$platformPage])
        @include('software::layouts.admin.sections.template' ,['open'=>'true','folder'=>'platform','instance'=>$platformPage])
    @endsection


    @section('aside')

    @endsection

</x-admin-editor-layout>
