<x-main::admin-editor-layout>
    @section('title' , __('new :title',['title'=>__('job opportunity')]))))
    @section('formRoute',route('admin.occupations.opportunities.store'))
    @section('header-description' , __("in this window you create a new :title" , ["title"=>__('job opportunity')]))


    @section('hero-start-section')
            <x-main::link-header :title="__(':title list',['title'=>__('opportunities')])" :href="route('admin.occupations.opportunities.index')"/>
    @endsection
    @section('hero-end-section')

    @endsection

    @section('main')
        @include('main::layouts.admin.sections.title')
        @include('main::layouts.admin.sections.text-editor')
        <div class="flex flex-col gap-6">
            @include('employment::layouts.admin.sections.requirements' ,['title'=>__('requirements') ,'open'=>'false'])
            @include('employment::layouts.admin.sections.advantages' ,['title'=>__('advantages') ,'open'=>'false'])
        </div>
    @endsection

    @section('aside')
        @include('main::layouts.admin.sections.image' ,['open'=>'true' , 'column'=>'featured_image','title'=>'featured image'])

        @include('main::layouts.admin.sections.publish-status' ,['title'=>__('status'),'open'=>true])
    @endsection

</x-main::admin-editor-layout>
