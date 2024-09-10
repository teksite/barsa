<x-main::admin-editor-layout :instance="$certificate" method="PATCH">
    @section('title' , __('edit :title',['title'=>__('certificate')]))))
    @section('header-description' , __("in this window you can edit the :title (:item)", ['title'=>__('certificate') , 'item'=>$certificate->title]))

    @section('formRoute',route('admin.certificates.update', $certificate))

    @section('hero-start-section')
        <x-main::link-header :title="__(':title list',['title'=>__('certificates')])" :href="route('admin.certificates.index')"/>

    @can('certificate-create')
         <x-main::link-header :title="__('new :title',['title'=>__('certificate')])" :href="route('admin.certificates.create')"/>@endcan
    @endsection
    @section('hero-end-section')
        @can('certificate-delete')
            <x-main::link-delete :route="route('admin.certificates.destroy' , $certificate)" title="{{$certificate->name}}"/>
        @endcan
    @endsection

    @section('top')
        @include('main::layouts.admin.sections.title',['instance'=>$certificate])
    @endsection

    @section('main')
        @include('main::layouts.admin.sections.text-editor',['instance'=>$certificate])
    @endsection


    @section('aside')
        @include('main::layouts.admin.sections.image' ,['open'=>'true' , 'column'=>'featured_image','title'=>'featured image','instance'=>$certificate])
        @include('certificate::layouts.admin.sections.group' ,['open'=>'true' ,'title'=>'template','instance'=>$certificate])

    @endsection


    @section('aside')

    @endsection

</x-main::admin-editor-layout>
