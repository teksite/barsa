<x-main::admin-editor-layout>
    @section('title' , __('new :title',['title'=>__('episode')]))
    @section('formRoute',route('admin.academy.courses.episodes.store' , $course))
    @section('header-description' , __("in this window you create a new :title for :item" , ["title"=>__('episode') ,'item'=>$course->title]))
    @section('hero-start-section')
        <x-main::link.header :title="__('all :title',['title' =>__('episodes')])" :href="route('admin.academy.courses.episodes.index' , $course)"/>
    @endsection
    @section('hero-end-section')
    @endsection
    @section('top')
        @include('main::layouts.admin.sections.title')
        @include('main::layouts.admin.sections.slug')
    @endsection
    @section('main')
        @include('main::layouts.admin.sections.text',['name'=>'excerpt' ,'column'=>'excerpt' ,'title'=>__('excerpt')])
        @include('main::layouts.admin.sections.text-editor',['name'=>'body' ,'column'=>'body' ,'title'=>__('body')])
        @include('academy::layouts.admin.sections.video-file' ,['open'=>'true'])


        <section class="grid gap-6 md:grid-cols-3 items-start">
            @include('academy::layouts.admin.sections.chapter' ,['open'=>'true' ,'instance'=>$course])
            @include('academy::layouts.admin.sections.order' ,['open'=>'true'])
            @include('academy::layouts.admin.sections.type' ,['open'=>'true'])
        </section>

        <section class="grid gap-6 md:grid-cols-2 items-start">
            @include('academy::layouts.admin.sections.get-courses' ,['open'=>'true'])
            @include('academy::layouts.admin.sections.get-episodes' ,['open'=>'true'])
        </section>

        @include('main::layouts.admin.sections.seo')
    @endsection
    @section('aside')
        @include('main::layouts.admin.sections.image',['open'=>'true', 'name'=>'featured_image', 'title'=>'featured_image', 'column'=>'featured_image'])
        @include('main::layouts.admin.sections.tags',['open'=>'false'])
        @include('main::layouts.admin.sections.publish-status',['open'=>'false'])
    @endsection
    @push('headerScripts')
        @vite(['Modules/Academy/resources/assets/js/app.js'])
    @endpush
</x-main::admin-editor-layout>
