<x-main::admin-editor-layout :instance="$catalog" method="PATCH">
    @section('title',__('edit :title',['title'=>__('catalog')]))
    @section('header-description',__('in this window you can see and edit the :title (:item)',['title'=>__('catalog'),'item'=>$catalog->title]))
    @section('formRoute',route('admin.catalogs.update', $catalog))
    @section('hero-start-section')
        <x-main::link.header :href="route('admin.catalogs.index')" :title="__('all :title',['title'=>__('catalogs')])" />
        @can('catalog-create')
            <x-main::link.header :href="route('admin.catalogs.create')" :title="__('new :title',['title'=>__('catalog')])" />
        @endcan
    @endsection
    @section('hero-end-section')
        @can('catalog-delete')
            <x-main::link.delete :route="route('admin.catalogs.destroy' , $catalog)" title="{{$catalog->title}}"/>
        @endcan
    @endsection
    @section('main')
        @include('main::layouts.admin.sections.title',['instance'=>$catalog])

        @include('main::layouts.admin.sections.text',['name'=>'excerpt' ,'column'=>'excerpt' ,'title'=>__('excerpt'),'instance'=>$catalog])
        @include('main::layouts.admin.sections.file',['instance'=>$catalog])
    @endsection
    @section('aside')
        @include('main::layouts.admin.sections.image',['open'=>'true', 'name'=>'featured_image', 'title'=>'featured_image', 'column'=>'featured_image','instance'=>$catalog])
    @endsection

</x-main::admin-editor-layout>
