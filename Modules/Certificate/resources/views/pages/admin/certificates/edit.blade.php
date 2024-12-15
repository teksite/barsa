<x-main::admin-editor-layout :instance="$certificate" method="PATCH">
    @section('title',__('edit :title',['title'=>__('certificate')]))
    @section('header-description',__('in this window you can see and edit the :title (:item)',['title'=>__('certificate'),'item'=>$certificate->title]))
    @section('formRoute',route('admin.certificates.update', $certificate))
    @section('hero-start-section')
        <x-main::link.header :href="route('admin.certificates.index')" :title="__('all :title',['title'=>__('certificates')])" />
        @can('certificate-create')
            <x-main::link.header :href="route('admin.certificates.create')" :title="__('new :title',['title'=>__('certificate')])" />
        @endcan
    @endsection
    @section('hero-end-section')
        @can('certificate-delete')
            <x-main::link.delete :route="route('admin.certificates.destroy' , $certificate)" title="{{$certificate->title}}"/>
        @endcan
    @endsection
    @section('top')
    @endsection
    @section('main')
        @include('main::layouts.admin.sections.title',['instance'=>$certificate])
        @include('main::layouts.admin.sections.text-editor',['name'=>'body' ,'column'=>'body' ,'title'=>__('body'),'instance'=>$certificate])
    @endsection
    @section('aside')
        @include('main::layouts.admin.sections.image',['open'=>'true', 'name'=>'featured_image', 'title'=>'featured_image', 'column'=>'featured_image','instance'=>$certificate])
        @include('certificate::layouts.admin.sections.group',['instance'=>$certificate])
    @endsection

</x-main::admin-editor-layout>
