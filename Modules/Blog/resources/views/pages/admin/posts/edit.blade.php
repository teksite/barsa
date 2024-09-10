<x-main::admin-editor-layout :instance="$post" method="PATCH">
    @section('title' , __('edit :title',['title'=>__('post')]))))
    @section('header-description' , __("in this window you can edit the :title (:item)", ['title'=>__('post') , 'item'=>$post->title]))

    @section('formRoute',route('admin.posts.update', $post))

    @section('hero-start-section')
        <x-main::link-header :title="__(':title list',['title'=>__('posts')])" :href="route('admin.posts.index')"/>
    @can('post-create')

            <x-main::link-header :title="__('new :title',['title'=>__('post')])" :href="route('admin.posts.create')"/>

        @endcan
    @endsection
    @section('hero-end-section')
        @can('post-delete')
            <x-main::link-delete :route="route('admin.posts.destroy' , $post)" title="{{$post->name}}"/>
        @endcan
    @endsection

    @section('top')
        @include('main::layouts.admin.sections.title',['instance'=>$post])
        @include('main::layouts.admin.sections.slug',['instance'=>$post])
    @endsection

    @section('main')
        @include('main::layouts.admin.sections.text-editor',['instance'=>$post])
        @include('main::layouts.admin.sections.text' ,['open'=>'false' , 'name'=>'excerpt','column'=>'excerpt','title'=>'excerpt','instance'=>$post])
        @include('main::layouts.admin.sections.seo',['instance'=>$post])

    @endsection


    @section('aside')
        @include('main::layouts.admin.sections.image' ,['open'=>'true' , 'column'=>'featured_image','title'=>'featured image','instance'=>$post])
        @include('main::layouts.admin.sections.template' ,['open'=>'true' , 'path'=>'resources/views/pages/blog/templates','instance'=>$post])
        @include('blog::layouts.admin.sections.pinned' ,['open'=>'true','instance'=>$post])

        @include('blog::layouts.admin.sections.categories' ,['open'=>'true' ,'title'=>'categories','instance'=>$post])
        @include('main::layouts.admin.sections.tag' ,['open'=>'true' , 'title'=>'tags','instance'=>$post])
        @include('main::layouts.admin.sections.publish-date' ,['open'=>'true','instance'=>$post])

        @include('main::layouts.admin.sections.publish-status' ,['open'=>'true' ,'instance'=>$post])


    @endsection


    @section('aside')

    @endsection

</x-main::admin-editor-layout>
