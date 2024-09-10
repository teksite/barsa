<x-main::admin-editor-layout :instance="$category" method="PATCH">
    @section('title' , __('edit :title',['title'=>__('category')]))))
    @section('header-description' , __("in this window you can edit the :title (:item)", ['title'=>__('category') , 'item'=>$category->title]))

    @section('formRoute',route('admin.posts.categories.update', $category))

    @section('hero-start-section')
        <x-main::link-header :title="__(':title list',['title'=>__('categories')])"
                             :href="route('admin.posts.categories.index')"/>
        @can('post-create')
            <x-main::link-header :title="__('new :title',['title'=>__('category')])"
                                 :href="route('admin.posts.categories.create')"/>
        @endcan
    @endsection
    @section('hero-end-section')
        @can('post-delete')
            <x-main::link-delete :route="route('admin.posts.categories.destroy' , $category)"
                                 title="{{$category->title}}"/>
        @endcan
    @endsection

    @section('top')
        @include('main::layouts.admin.sections.title',['instance'=>$category])
        @include('main::layouts.admin.sections.slug',['instance'=>$category])
    @endsection

    @section('main')
        @include('blog::layouts.admin.sections.categories-creation' ,['open'=>'true' ,'title'=>'parent' ,'instance'=>$category])
        @include('main::layouts.admin.sections.text-editor' ,['open'=>'false' ,'instance'=>$category ])
    @endsection


    @section('aside')
        @include('main::layouts.admin.sections.image' ,['open'=>'true' , 'column'=>'featured_image','title'=>'featured image','instance'=>$category])
    @endsection


    @section('aside')

    @endsection

</x-main::admin-editor-layout>
