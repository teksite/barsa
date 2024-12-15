<x-main::admin-editor-layout :instance="$solution" method="PATCH">
    @section('title',__('edit :title',['title'=>__('solution')]))
    @section('header-description',__('in this window you can see and edit the :title (:item)',['title'=>__('solution'),'item'=>$solution->title]))
    @section('formRoute',route('admin.solutions.update', $solution))
    @section('hero-start-section')
        <x-main::link.header :href="route('admin.solutions.index')" :title="__('all :title',['title'=>__('solutions')])" />
        <x-main::link.header :title="__(':title list',['title' =>__('groups')])" :href="route('admin.solutions.groups.index',$solution)"/>
        <x-main::link.header :title="__(':title list',['title' =>__('software')])" :href="route('admin.solutions.software.index',$solution)"/>
    @can('software-create')
            <x-main::link.header :href="route('admin.solutions.create')" :title="__('new :title',['title'=>__('solution')])" />
        @endcan
    @endsection
    @section('hero-end-section')
        @can('software-delete')
            <x-main::link.delete :route="route('admin.solutions.destroy' , $solution)" title="{{$solution->title}}"/>
        @endcan
    @endsection
    @section('top')
        @include('main::layouts.admin.sections.title',['instance'=>$solution])
        @include('main::layouts.admin.sections.slug',['instance'=>$solution])
    @endsection
    @section('main')
        @include('main::layouts.admin.sections.single-input',['name'=>'motto' ,'column'=>'motto' ,'title'=>__('motto'),'instance'=>$solution])

        @include('main::layouts.admin.sections.text',['name'=>'excerpt' ,'column'=>'excerpt' ,'title'=>__('excerpt'),'instance'=>$solution])
        @include('main::layouts.admin.sections.text-editor' ,['open'=>'true' , 'name'=>'introduction','column'=>'introduction','title'=>'introduction','instance'=>$solution])
        @include('main::layouts.admin.sections.text-editor',['name'=>'body' ,'column'=>'body' ,'title'=>__('body'),'instance'=>$solution])

        <section class="grid gap-6 md:grid-cols-3 items-start">
            @include('main::layouts.admin.sections.get-models' ,['open'=>'true','multiple'=>false,'label'=>__('article'),'dataValue'=>'id' ,'dataLabel'=>'title'  ,'dataSearch'=>'title' ,'name'=>'article_id' ,'url'=>route('admin.ajax.blog.articles.get'),'instance'=>$solution->article])
            @include('main::layouts.admin.sections.get-models' ,['open'=>'true','multiple'=>false,'label'=>__('catalog'),'dataValue'=>'id' ,'dataLabel'=>'title'  ,'dataSearch'=>'title' ,'name'=>'catalog_id' ,'url'=>route('admin.ajax.catalogs.get'),'instance'=>$solution->catalog])
            @include('main::layouts.admin.sections.get-models' ,['open'=>'true','multiple'=>false,'label'=>__('posts category'),'dataValue'=>'id' ,'dataLabel'=>'title'  ,'dataSearch'=>'title' ,'name'=>'category_id' ,'url'=>route('admin.ajax.blog.categories.get'),'instance'=>$solution->postCategory])
            <div class="col-span-3">
                @include('main::layouts.admin.sections.get-models' ,['open'=>'true','multiple'=>true,'label'=>__('customers'),'dataValue'=>'id' ,'dataLabel'=>'title'  ,'dataSearch'=>'title' ,'name'=>'customers[]' ,'url'=>route('admin.ajax.customers.get'),'instance'=>$solution->customers])
            </div>
        </section>
        @include('system::layouts.admin.sections.features' ,['open'=>'false','instance'=>$solution])
        @include('system::layouts.admin.sections.properties' ,['open'=>'false','instance'=>$solution])
        @include('system::layouts.admin.sections.benefits' ,['open'=>'false','instance'=>$solution])
        @include('main::layouts.admin.sections.faq' ,['open'=>'false','instance'=>$solution])

        @include('main::layouts.admin.sections.seo',['instance'=>$solution])

    @endsection
    @section('aside')
        @include('main::layouts.admin.sections.image' ,['open'=>'true' , 'name'=>'featured_image', 'column'=>'featured_image','title'=>'featured image','instance'=>$solution])
        @include('main::layouts.admin.sections.image' ,['type'=>'gallery','open'=>'true' , 'column'=>'gallery','title'=>'gallery','instance'=>$solution])
        @include('main::layouts.admin.sections.image' ,['open'=>'true' , 'name'=>'icon', 'column'=>'icon','title'=>'icon','instance'=>$solution])
        @include('main::layouts.admin.sections.video' ,['open'=>'true','preview'=>true,'instance'=>$solution])
        @include('main::layouts.admin.sections.tags',['open'=>'false','instance'=>$solution])
        @include('main::layouts.admin.sections.publish-status',['open'=>'false' ,'date'=>false , 'instance'=>$solution])
    @endsection

</x-main::admin-editor-layout>
