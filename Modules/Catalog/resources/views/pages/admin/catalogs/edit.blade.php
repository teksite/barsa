<x-main::admin-editor-layout :instance="$catalog" method="PATCH">
    @section('title' , __('edit :title',['title'=>__('catalog')]))))
    @section('header-description' , __("in this window you can edit the :title (:item)", ['title'=>__('catalog') , 'item'=>$catalog->title]))

    @section('formRoute',route('admin.catalogs.update', $catalog))

    @section('hero-start-section')
        <x-main::link-header :title="__(':title list',['title' =>__('catalogs')])" :href="route('admin.catalogs.index')"/>
    @can('catalog-create')
            <x-main::link-header :title="__('new :title',['title' =>__('catalog')])" :href="route('admin.catalogs.create')"/>
        @endcan
    @endsection
    @section('hero-end-section')
        @can('catalog-delete')
            <x-main::link-delete :route="route('admin.catalogs.destroy' , $catalog)" title="{{$catalog->name}}"/>
        @endcan
    @endsection

    @section('top')
        @include('main::layouts.admin.sections.title',['instance'=>$catalog])
    @endsection

    @section('main')
        @include('main::layouts.admin.sections.text' ,['open'=>'true' , 'name'=>'excerpt','column'=>'excerpt','title'=>'excerpt','instance'=>$catalog])
        @include('catalog::layouts.admin.sections.file' ,['open'=>'true','instance'=>$catalog])


    @endsection


    @section('aside')
        @include('main::layouts.admin.sections.image' ,['open'=>'true' , 'column'=>'featured_image','title'=>'featured image','instance'=>$catalog])

    @endsection


    @section('aside')

    @endsection

</x-main::admin-editor-layout>
