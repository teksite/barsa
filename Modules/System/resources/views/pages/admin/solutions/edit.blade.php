<x-main::admin-editor-layout :instance="$solution" method="PATCH">
    @section('title' , __('edit :title',['title'=>__('solution')]))
    @section('header-description' , __("in this window you can edit the :title (:item)", ['title'=>__('solution') , 'item'=>$solution->title]))

    @section('formRoute',route('admin.solutions.update', $solution))

    @section('hero-start-section')
        <x-main::link-header :title="__(':title list',['title'=>__('solutions')])"
                             :href="route('admin.solutions.index')"/>

        @can('software-create')
            <x-main::link-header :title="__('new :title',['title'=>__('solution')])"
                                 :href="route('admin.solutions.create')"/>

        @endcan
    @endsection
    @section('hero-end-section')
        <x-main::link-header :title="__(':title list',['title' =>__('software')])" :href="route('admin.solutions.software.index' , $solution)"/>

    @can('software-delete')
            <x-main::link-delete :route="route('admin.solutions.destroy' , $solution)" title="{{$solution->name}}"/>
        @endcan
    @endsection

    @section('top')
        @include('main::layouts.admin.sections.title',['instance'=>$solution])
        @include('main::layouts.admin.sections.slug',['instance'=>$solution])
    @endsection

    @section('main')
        @include('system::layouts.admin.sections.motto' ,['open'=>'true','instance'=>$solution])

        @include('main::layouts.admin.sections.text-editor' ,['open'=>'true' , 'name'=>'introduction','column'=>'introduction','title'=>'introduction','instance'=>$solution])
        @include('main::layouts.admin.sections.text-editor',['instance'=>$solution])

        <section class="grid gap-6 md:grid-cols-3 items-start">
            @include('blog::layouts.admin.sections.articles' ,['open'=>'true','instance'=>$solution])
            @include('system::layouts.admin.sections.catalogues' ,['open'=>'true','instance'=>$solution])
            @include('system::layouts.admin.sections.categories' ,['open'=>'true','instance'=>$solution])
            <div class="col-span-2">
                @include('customer::layouts.admin.sections.customer' ,['open'=>'true','instance'=>$solution])
            </div>
        </section>

        @include('system::layouts.admin.sections.features' ,['open'=>'false','instance'=>$solution])
        @include('system::layouts.admin.sections.properties' ,['open'=>'false','instance'=>$solution])
        @include('system::layouts.admin.sections.benefits' ,['open'=>'false','instance'=>$solution])

        @include('system::layouts.admin.sections.faq' ,['open'=>'false','instance'=>$solution])


        @include('main::layouts.admin.sections.text' ,['open'=>'false' , 'name'=>'excerpt','column'=>'excerpt','title'=>'excerpt','instance'=>$solution])
        @include('main::layouts.admin.sections.seo',['instance'=>$solution])
    @endsection


    @section('aside')
        @include('main::layouts.admin.sections.image' ,['open'=>'true' ,'name'=>'featured_image', 'column'=>'featured_image','title'=>'featured image','instance'=>$solution])
        @include('main::layouts.admin.sections.image' ,['type'=>'gallery','open'=>'true' , 'column'=>'gallery','title'=>'gallery','instance'=>$solution])
        @include('main::layouts.admin.sections.image' ,['open'=>'true' ,'name'=>'icon' ,'column'=>'icon','title'=>'icon','instance'=>$solution])
        @include('system::layouts.admin.sections.video' ,['open'=>'true','preview'=>true,'instance'=>$solution])
        @include('main::layouts.admin.sections.tag' ,['open'=>'true' , 'title'=>'tags','instance'=>$solution])

        @include('main::layouts.admin.sections.template' ,['open'=>'true' , 'path'=>'resources/views/pages/systems/solutions/templates','instance'=>$solution])
        @include('main::layouts.admin.sections.publish-status' ,['open'=>'true','instance'=>$solution])

    @endsection

</x-main::admin-editor-layout>
