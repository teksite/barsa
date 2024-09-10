<x-main::admin-editor-layout>
    @section('title' , __('new :title',['title'=>__('certificate')]))))
    @section('formRoute',route('admin.certificates.store'))
    @section('header-description' , __("in this window you create a new :title" , ["title"=>__('certificate')]))

    @section('hero-start-section')
        <x-main::link-header :title="__(':title list',['title'=>__('certificates')])" :href="route('admin.certificates.index')"/>
    @endsection
    @section('hero-end-section') @endsection

    @section('top')
        @include('main::layouts.admin.sections.title')
    @endsection

    @section('main')
        @include('main::layouts.admin.sections.text-editor')
    @endsection


    @section('aside')
        @include('main::layouts.admin.sections.image' ,['open'=>'true' , 'column'=>'featured_image','title'=>'featured image',])
        @include('certificate::layouts.admin.sections.group' ,['open'=>'true' ,'title'=>'template'])


    @endsection

</x-main::admin-editor-layout>
