<x-main::admin-editor-layout>
    @section('title' , __('new :title',['title'=>__('certificate')]))
    @section('formRoute',route('admin.certificates.store'))
    @section('header-description' , __("in this window you create a new :title" , ["title"=>__('certificate')]))
    @section('hero-start-section')
        <x-main::link.header :title="__('all :title',['title' =>__('certificates')])" :href="route('admin.certificates.index')"/>
    @endsection
    @section('top')
    @endsection
    @section('main')
        @include('main::layouts.admin.sections.title')
        @include('main::layouts.admin.sections.text-editor',['name'=>'body' ,'column'=>'body' ,'title'=>__('body')])
    @endsection
    @section('aside')
        @include('main::layouts.admin.sections.image',['open'=>'true', 'name'=>'featured_image', 'title'=>'featured_image', 'column'=>'featured_image'])
        @include('certificate::layouts.admin.sections.group')
        @include('main::layouts.admin.sections.publish',['open'=>'false'])
    @endsection

</x-main::admin-editor-layout>
