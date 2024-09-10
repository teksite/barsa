<x-main::admin-editor-layout :instance="$article" method="PATCH">
    @section('title' , __('edit :title',['title'=>__('article')]))))
    @section('header-description' , __("in this window you can edit the :title (:item)", ['title'=>__('article') , 'item'=>$article->title]))

    @section('formRoute',route('admin.articles.update', $article))

    @section('hero-start-section')
        <x-main::link-header :title="__(':title list',['title'=>__('articles')])" :href="route('admin.articles.index')"/>
    @can('post-create')
            <x-main::link-header :title="__('new :title',['title'=>__('articles')])" :href="route('admin.articles.create')"/>
        @endcan
    @endsection
    @section('hero-end-section')
        @can('post-delete')
            <x-main::link-delete :route="route('admin.articles.destroy' , $article)" title="{{$article->name}}"/>
        @endcan
    @endsection

    @section('top')
        @include('main::layouts.admin.sections.title',['instance'=>$article])
    @endsection

    @section('main')
        @include('main::layouts.admin.sections.text' ,['open'=>'true' , 'name'=>'excerpt','column'=>'excerpt','title'=>'excerpt' , 'instance'=>$article])
        @include('main::layouts.admin.sections.text-editor', ['instance'=>$article])
            @endsection


    @section('aside')

    @endsection

</x-main::admin-editor-layout>
