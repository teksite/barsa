<x-main::admin-editor-layout>
    @section('title' , __('new :title',['title'=>__('document')]))
    @section('formRoute',route('admin.documentaries.documents.store'))
    @section('header-description' , __("in this window you create a new :title" , ["title"=>__('document')]))
    @section('hero-start-section')
        <x-main::link.header :title="__('all :title',['title' =>__('documents')])" :href="route('admin.documentaries.documents.index')"/>
    @endsection
    @section('hero-end-section')
    @endsection
    @section('top')
            @include('main::layouts.admin.sections.title')
            @include('main::layouts.admin.sections.slug')
    @endsection
    @section('main')
        @include('documentary::layouts.admin.sections.link',['open'=>'true',])
        @include('main::layouts.admin.sections.text-editor',['name'=>'body' ,'column'=>'body' ,'title'=>__('body')])
        @include('main::layouts.admin.sections.seo')
    @endsection
    @section('aside')
        @include('main::layouts.admin.sections.image',['open'=>'true', 'name'=>'featured_image', 'title'=>'featured_image', 'column'=>'featured_image'])
        @include('documentary::layouts.admin.sections.categories',['open'=>'true',])
        @include('main::layouts.admin.sections.order',['open'=>'true' ,'default'=>\Modules\Documentary\Models\Document::query()->max('order')])
        @include('main::layouts.admin.sections.tags',['open'=>'false'])
    @endsection

</x-main::admin-editor-layout>
