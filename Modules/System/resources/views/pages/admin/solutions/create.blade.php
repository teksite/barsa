<x-main::admin-editor-layout>
    @section('title' , __('new :title',['title'=>__('solution')]))
    @section('formRoute',route('admin.solutions.store'))
    @section('header-description' , __("in this window you create a new :title" , ["title"=>__('solution')]))
    @section('hero-start-section')
        <x-main::link.header :title="__('all :title',['title' =>__('solutions')])"
                             :href="route('admin.solutions.index')"/>
    @endsection
    @section('hero-end-section')
    @endsection
    @section('top')
        @include('main::layouts.admin.sections.title')
        @include('main::layouts.admin.sections.slug')
    @endsection
    @section('main')
        @include('main::layouts.admin.sections.single-input',['name'=>'motto' ,'column'=>'motto' ,'title'=>__('motto')])

        @include('main::layouts.admin.sections.text',['name'=>'excerpt' ,'column'=>'excerpt' ,'title'=>__('excerpt')])
        @include('main::layouts.admin.sections.text-editor' ,['open'=>'true' , 'name'=>'introduction','column'=>'introduction','title'=>'introduction',])
        @include('main::layouts.admin.sections.text-editor',['name'=>'body' ,'column'=>'body' ,'title'=>__('body')])

        <section class="grid gap-6 md:grid-cols-3 items-start">
            @include('main::layouts.admin.sections.get-models' ,['open'=>'true','multiple'=>false,'label'=>__('article'),'dataValue'=>'id' ,'dataLabel'=>'title'  ,'dataSearch'=>'title' ,'name'=>'article_id' ,'url'=>route('admin.ajax.blog.articles.get')])
            @include('main::layouts.admin.sections.get-models' ,['open'=>'true','multiple'=>false,'label'=>__('catalog'),'dataValue'=>'id' ,'dataLabel'=>'title'  ,'dataSearch'=>'title' ,'name'=>'catalog_id' ,'url'=>route('admin.ajax.catalogs.get')])
            @include('main::layouts.admin.sections.get-models' ,['open'=>'true','multiple'=>false,'label'=>__('posts category'),'dataValue'=>'id' ,'dataLabel'=>'title'  ,'dataSearch'=>'title' ,'name'=>'category_id' ,'url'=>route('admin.ajax.blog.categories.get')])
            <div class="col-span-3">
                @include('main::layouts.admin.sections.get-models' ,['open'=>'true','multiple'=>true,'label'=>__('customers'),'dataValue'=>'id' ,'dataLabel'=>'title'  ,'dataSearch'=>'title' ,'name'=>'customers[]' ,'url'=>route('admin.ajax.customers.get')])
            </div>
        </section>
                @include('system::layouts.admin.sections.features' ,['open'=>'false'])
                @include('system::layouts.admin.sections.properties' ,['open'=>'false'])
                @include('system::layouts.admin.sections.benefits' ,['open'=>'false'])
        @include('main::layouts.admin.sections.faq' ,['open'=>'false'])

        @include('main::layouts.admin.sections.seo')

    @endsection
    @section('aside')
        @include('main::layouts.admin.sections.image' ,['open'=>'true' , 'name'=>'featured_image', 'column'=>'featured_image','title'=>'featured image',])
        @include('main::layouts.admin.sections.image' ,['type'=>'gallery','open'=>'true' , 'column'=>'gallery','title'=>'gallery',])
        @include('main::layouts.admin.sections.image' ,['open'=>'true' , 'name'=>'icon', 'column'=>'icon','title'=>'icon',])
        @include('main::layouts.admin.sections.video' ,['open'=>'true','preview'=>true])
        @include('main::layouts.admin.sections.template',['open'=>'true','path'=>'resources/views/pages/systems/solutions/templates'])
        @include('main::layouts.admin.sections.tags',['open'=>'false'])
        @include('main::layouts.admin.sections.publish-status',['open'=>'false' ,'date'=>false])
    @endsection

</x-main::admin-editor-layout>
