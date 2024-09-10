<x-main::admin-editor-layout>
    @section('title' , __('new :title',['title'=>__('software')]))

    @section('formRoute',route('admin.solutions.software.store',$solution))
    @section('header-description' , __("in this window you create a new :title for :item" , ["title"=>__('software') , 'item'=>$solution->title]))


    @section('hero-start-section')
        <x-main::link-header :title="__(':title list',['title' =>__('software')])" :href="route('admin.solutions.software.index',$solution)"/>
    @endsection
    @section('hero-end-section') @endsection

    @section('top')
        @include('main::layouts.admin.sections.title')
        @include('main::layouts.admin.sections.slug')
    @endsection

    @section('main')
        @include('system::layouts.admin.sections.motto' ,['open'=>'true'])
        @include('main::layouts.admin.sections.text-editor' ,['open'=>'true' , 'name'=>'introduction','column'=>'introduction','title'=>'introduction',])
        @include('main::layouts.admin.sections.text-editor')

        <section class="grid gap-6 md:grid-cols-3 items-start">
            @include('blog::layouts.admin.sections.articles' ,['open'=>'true'])
            @include('system::layouts.admin.sections.categories' ,['open'=>'true'])
            @include('system::layouts.admin.sections.group' ,['parent'=>$solution ,'open'=>'true'])
            <div class="col-span-2">
                @include('customer::layouts.admin.sections.customer' ,['open'=>'true'])
            </div>
        </section>
        @include('system::layouts.admin.sections.features' ,['open'=>'false'])
        @include('system::layouts.admin.sections.properties' ,['open'=>'false'])
        @include('system::layouts.admin.sections.benefits' ,['open'=>'false'])

        @include('system::layouts.admin.sections.faq' ,['open'=>'false'])
        @include('main::layouts.admin.sections.text' ,['open'=>'false' , 'name'=>'excerpt','column'=>'excerpt','title'=>'excerpt',])
        @include('main::layouts.admin.sections.seo')
    @endsection


    @section('aside')
        @include('main::layouts.admin.sections.image' ,['open'=>'true' , 'name'=>'featured_image','column'=>'featured_image','title'=>'featured image',])
        @include('main::layouts.admin.sections.image' ,['open'=>'true' , 'name'=>'banner', 'column'=>'icon','title'=>'banner'])
        @include('main::layouts.admin.sections.image' ,['open'=>'true' , 'name'=>'icon', 'column'=>'icon','title'=>'icon',])
        @include('system::layouts.admin.sections.video' ,['open'=>'true','preview'=>true])
        @include('main::layouts.admin.sections.tag' ,['open'=>'true' , 'title'=>'tags',])

        @include('main::layouts.admin.sections.template' ,['open'=>'true' , 'path'=>'resources/views/pages/systems/software/templates','instance'=>$solution])
        @include('main::layouts.admin.sections.publish-status' ,['open'=>'true','instance'=>$solution])

    @endsection

</x-main::admin-editor-layout>
