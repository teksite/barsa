<x-main::admin-editor-layout :instance="$episode" method="PATCH">
    @section('title' , __('edit :title',['title'=>__('episode')]))))
    @section('header-description' , __("in this window you can edit the :title (:item)", ['title'=>__('episode') ."($episode->title)", 'item'=>$course->title]))

    @section('formRoute',route('admin.courses.episodes.update',[$course,$episode]))

    @section('hero-start-section')
        <x-main::link-header :title="__(':title list',['title'=>__('episodes')])" :href="route('admin.courses.episodes.index',$course)"/>
        <x-main::link-header :title="__('edit :title',['title'=>__('course')])" :href="route('admin.courses.edit',$course)"/>

    @can('course-create')
            <x-main::link-header :title="__('new :title',['title'=>__('episode')])" :href="route('admin.courses.episodes.create',$course)"/>
        @endcan
    @endsection
    @section('hero-end-section')
        @can('course-delete')
            <x-main::link-delete :route="route('admin.courses.episodes.destroy' , [$course,$episode])" title="{{$episode->name}}"/>
        @endcan
    @endsection

    @section('top')
        @include('main::layouts.admin.sections.title',['instance'=>$episode])
        @include('main::layouts.admin.sections.slug',['instance'=>$episode])
    @endsection

    @section('main')
        @include('main::layouts.admin.sections.text-editor',['instance'=>$episode])
        @include('academy::layouts.admin.sections.video-file' ,['open'=>'true','instance'=>$episode])

        <section class="grid gap-6 md:grid-cols-3 items-start">
            @include('academy::layouts.admin.sections.chapter' ,['open'=>'true' ,'course'=>$course ,'instance'=>$episode])
            @include('academy::layouts.admin.sections.order' ,['open'=>'true' ,'instance'=>$episode])
            @include('academy::layouts.admin.sections.type' ,['open'=>'true','instance'=>$episode])
        </section>

        <section class="grid gap-6 md:grid-cols-2 items-start">
            @include('academy::layouts.admin.sections.courses' ,['open'=>'true','instance'=>$episode])
            @include('academy::layouts.admin.sections.episodes' ,['open'=>'true','instance'=>$episode])
        </section>

        @include('main::layouts.admin.sections.text' ,['open'=>'false' , 'name'=>'excerpt','column'=>'excerpt','title'=>'excerpt','instance'=>$episode])
        @include('main::layouts.admin.sections.seo',['instance'=>$episode])
    @endsection


    @section('aside')
        @include('main::layouts.admin.sections.image' ,['open'=>'true' , 'column'=>'featured_image','title'=>'featured image','instance'=>$episode])
        @include('main::layouts.admin.sections.tag' ,['open'=>'true' , 'title'=>'tags','instance'=>$episode])
        @include('main::layouts.admin.sections.publish-status' ,['open'=>'true' , 'title'=>__('status'),'instance'=>$episode])

    @endsection


    @push('headerScripts')
        @vite(['Modules/Academy/resources/assets/js/admin-academy.js'])
    @endpush
</x-main::admin-editor-layout>
