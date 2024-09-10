<x-main::admin-editor-layout :instance="$software" method="PATCH">
    @section('title' , __('edit :title',['title'=>__('software')]))
    @section('header-description' , __("in this window you can edit the :title (:item)", ['title'=>__('software') , 'item'=>$software->title]))

    @section('formRoute',route('admin.solutions.software.update', [$solution, $software]))

    @section('hero-start-section')
        <x-main::link-header :title="__(':title list',['title' =>__('software')])" :href="route('admin.solutions.software.index',$solution)"/>

    @can('software-create')
            <x-main::link-header :title="__('new :title',['title' =>__('software')])" :href="route('admin.solutions.software.create',$solution)"/>
    @endcan

    @endsection
    @section('hero-end-section')
        @can('software-delete')
            <x-main::link-delete :route="route('admin.solutions.software.destroy' , [$solution , $software])" title="{{$software->name}}"/>
        @endcan
    @endsection

    @section('top')
        @include('main::layouts.admin.sections.title',['instance'=>$software])
        @include('main::layouts.admin.sections.slug',['instance'=>$software])
    @endsection

    @section('main')
        @include('system::layouts.admin.sections.motto' ,['open'=>'true','instance'=>$software])
        @include('main::layouts.admin.sections.text-editor' ,['open'=>'true' , 'name'=>'introduction','column'=>'introduction','title'=>'introduction','instance'=>$software])
        @include('main::layouts.admin.sections.text-editor',['instance'=>$software])

        <section class="grid gap-6 md:grid-cols-3 items-start">
            @include('blog::layouts.admin.sections.articles' ,['open'=>'true','instance'=>$software])
            @include('system::layouts.admin.sections.categories' ,['open'=>'true','instance'=>$software])
            @include('system::layouts.admin.sections.group' ,['parent'=>$solution ,'open'=>'true','instance'=>$software])

            <div class="col-span-2">
                @include('customer::layouts.admin.sections.customer' ,['open'=>'true','instance'=>$software])
            </div>

        </section>
        @include('system::layouts.admin.sections.features' ,['open'=>'false','instance'=>$software])
        @include('system::layouts.admin.sections.properties' ,['open'=>'false','instance'=>$software])
        @include('system::layouts.admin.sections.benefits' ,['open'=>'false','instance'=>$software])

        @include('system::layouts.admin.sections.faq' ,['open'=>'false','instance'=>$software])
        @include('main::layouts.admin.sections.text' ,['open'=>'false' , 'name'=>'excerpt','column'=>'excerpt','title'=>'excerpt','instance'=>$software])
        @include('main::layouts.admin.sections.seo',['instance'=>$software])
    @endsection


    @section('aside')
        @include('main::layouts.admin.sections.image' ,['open'=>'true' , 'column'=>'featured_image', 'name'=>'featured_image','title'=>'featured image','instance'=>$software])
        @include('main::layouts.admin.sections.image' ,['open'=>'true' , 'column'=>'banner', 'name'=>'banner','title'=>'banner','instance'=>$software])
        @include('main::layouts.admin.sections.image' ,['open'=>'true' , 'column'=>'icon', 'name'=>'icon','title'=>'icon','instance'=>$software,])
        @include('system::layouts.admin.sections.video' ,['open'=>'true','preview'=>true,'instance'=>$software])
        @include('main::layouts.admin.sections.tag' ,['open'=>'true' , 'title'=>'tags','instance'=>$software])

        @include('main::layouts.admin.sections.template' ,['open'=>'true' , 'path'=>'resources/views/pages/systems/software/templates','instance'=>$software])
        @include('main::layouts.admin.sections.publish-status' ,['open'=>'true','instance'=>$software])
    @endsection

</x-main::admin-editor-layout>
