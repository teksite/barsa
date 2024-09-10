<x-main::admin-layout>
    @section('title' , __(':title list',['title'=>__('categories')]))
    @section('header-description' , __("in this window you can see all :title", ['title'=>__('categories')]))

    @section('hero-start')
        @can('post-create')
            <x-main::link-header :title="__('new :title',['title'=>__('category')])" :href="route('admin.posts.categories.create')"/>
        @endcan
    @endsection

    @section('hero-end')
        <x-main::search/>
    @endsection

    @include('blog::layouts.admin.sections.categories-tree' ,['open'=>'true' ,'title'=>'all categories','instance'=>$categories])

</x-main::admin-layout>
