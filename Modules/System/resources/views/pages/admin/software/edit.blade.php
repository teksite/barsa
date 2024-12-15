<x-main::admin-editor-layout :instance="$software" method="PATCH">
    @section('title',__('edit :title',['title'=>__('solution')]))
    @section('header-description',__('in this window you can see and edit the :title (:item)',['title'=>__('solution'),'item'=>$solution->title]))
    @section('formRoute',route('admin.solutions.software.update', [$solution , $software]))
    @section('hero-start-section')
        <x-main::link.header :href="route('admin.solutions.index')" :title="__('all :title',['title'=>__('solutions')])" />
        <x-main::link.header :title="__(':title list',['title' =>__('software')])" :href="route('admin.solutions.software.index',$solution)"/>
    @can('software-create')
            <x-main::link.header :href="route('admin.solutions.software.create' , $solution)" :title="__('new :title',['title'=>__('software')])" />
        @endcan
    @endsection
    @section('hero-end-section')
        @can('software-delete')
            <x-main::link.delete :route="route('admin.solutions.software.destroy' , [$solution , $software])" title="{{$software->title}}"/>
        @endcan
    @endsection
    @section('top')
        @include('main::layouts.admin.sections.title',['instance'=>$software])
        @include('main::layouts.admin.sections.slug',['instance'=>$software])
    @endsection
    @section('main')
        @include('main::layouts.admin.sections.single-input',['name'=>'motto' ,'column'=>'motto' ,'title'=>__('motto'),'instance'=>$software])

        @include('main::layouts.admin.sections.text',['name'=>'excerpt' ,'column'=>'excerpt' ,'title'=>__('excerpt'),'instance'=>$software])
        @include('main::layouts.admin.sections.text-editor' ,['open'=>'true' , 'name'=>'introduction','column'=>'introduction','title'=>'introduction','instance'=>$software])
        @include('main::layouts.admin.sections.text-editor',['name'=>'body' ,'column'=>'body' ,'title'=>__('body'),'instance'=>$software])

        <section class="grid gap-6 md:grid-cols-3 items-start">
            @include('main::layouts.admin.sections.get-models' ,['open'=>'true','multiple'=>false,'label'=>__('article'),'dataValue'=>'id' ,'dataLabel'=>'title'  ,'dataSearch'=>'title' ,'name'=>'article_id' ,'url'=>route('admin.ajax.blog.articles.get'),'instance'=>$software->article])
            @include('main::layouts.admin.sections.get-models' ,['open'=>'true','multiple'=>false,'label'=>__('catalog'),'dataValue'=>'id' ,'dataLabel'=>'title'  ,'dataSearch'=>'title' ,'name'=>'catalog_id' ,'url'=>route('admin.ajax.catalogs.get'),'instance'=>$software->catalog])

        @if($solution->groups()->count())
                @include('system::layouts.admin.sections.group' ,['open'=>'true','parent'=>$solution,'instance'=>$software])
            @endif
            <div class="col-span-3">
                @include('main::layouts.admin.sections.get-models' ,['open'=>'true','multiple'=>true,'label'=>__('customers'),'dataValue'=>'id' ,'dataLabel'=>'title'  ,'dataSearch'=>'title' ,'name'=>'customers[]' ,'url'=>route('admin.ajax.customers.get'),'instance'=>$software->customers])
            </div>
        </section>
        @include('system::layouts.admin.sections.features' ,['open'=>'false','instance'=>$software])
        @include('system::layouts.admin.sections.properties' ,['open'=>'false','instance'=>$software])
        @include('system::layouts.admin.sections.benefits' ,['open'=>'false','instance'=>$software])
        @include('main::layouts.admin.sections.faq' ,['open'=>'false','instance'=>$software])

        @include('main::layouts.admin.sections.seo',['instance'=>$software])

    @endsection
    @section('aside')
        @include('main::layouts.admin.sections.image' ,['open'=>'true' , 'name'=>'featured_image', 'column'=>'featured_image','title'=>'featured image', 'instance'=>$software])
        @include('main::layouts.admin.sections.image' ,['open'=>'true' , 'column'=>'banner','title'=>'banner','name'=>'banner', 'instance'=>$software])
        @include('main::layouts.admin.sections.image' ,['open'=>'true' , 'name'=>'icon', 'column'=>'icon','title'=>'icon', 'instance'=>$software])
        @include('main::layouts.admin.sections.video' ,['open'=>'true','preview'=>true, 'instance'=>$software])
        @include('main::layouts.admin.sections.template',['open'=>'true','path'=>'resources/views/pages/systems/software/templates', 'instance'=>$software])
        @include('main::layouts.admin.sections.tags',['open'=>'false', 'instance'=>$software])
        @include('main::layouts.admin.sections.publish-status',['open'=>'false' ,'date'=>false, 'instance'=>$software])
    @endsection

</x-main::admin-editor-layout>
