<x-main::admin-editor-layout :instance="$course" method="PATCH">
    @section('title',__('edit :title',['title'=>__('course')]))
    @section('header-description',__('in this window you can see and edit the :title (:item)',['title'=>__('course'),'item'=>$course->title]))
    @section('formRoute',route('admin.academy.courses.update', $course))
    @section('hero-start-section')
        <x-main::link.header :href="route('admin.academy.courses.index')" :title="__('all :title',['title'=>__('courses')])" />
        <x-main::link.header :href="route('admin.academy.courses.episodes.index' , $course)" :title="__('all :title',['title'=>__('episodes')])" />
        @can('course-create')
            <x-main::link.header :href="route('admin.academy.courses.create')" :title="__('new :title',['title'=>__('course')])" />
        @endcan
    @endsection
    @section('hero-end-section')
        @can('course-delete')
            <x-main::link.delete :route="route('admin.academy.courses.destroy' , $course)" title="{{$course->title}}"/>
        @endcan
    @endsection
    @section('top')
        @include('main::layouts.admin.sections.title',['instance'=>$course])
        @include('main::layouts.admin.sections.slug',['instance'=>$course])
    @endsection
    @section('main')
        @include('main::layouts.admin.sections.text',['name'=>'excerpt' ,'column'=>'excerpt' ,'title'=>__('excerpt') ,'instance'=>$course])
        @include('main::layouts.admin.sections.text-editor',['name'=>'body' ,'column'=>'body' ,'title'=>__('body') ,'instance'=>$course])
        <section class="grid gap-6 md:grid-cols-2 lg:grid-cols-2 xl:grid-cols-4 items-start">
            @include('academy::layouts.admin.sections.group' ,['open'=>'true' ,'instance'=>$course, 'multiple'=>false])
            @include('academy::layouts.admin.sections.order' ,['open'=>'true' ,'instance'=>$course])
            @include('academy::layouts.admin.sections.type' ,['open'=>'true' ,'instance'=>$course])
            @include('academy::layouts.admin.sections.mentor' ,['open'=>'true' ,'instance'=>$course])
        </section>
        @include('academy::layouts.admin.sections.chapter-maker' ,['open'=>'true' ,'instance'=>$course])

    @endsection
    @section('aside')
        @include('main::layouts.admin.sections.image',['open'=>'true', 'name'=>'featured_image', 'title'=>'featured_image', 'column'=>'featured_image' ,'instance'=>$course])
        @include('academy::layouts.admin.sections.complete' ,['open'=>'true' ,'instance'=>$course])
        @include('main::layouts.admin.sections.tags',['open'=>'false' ,'instance'=>$course])
        @include('main::layouts.admin.sections.publish-status',['open'=>'false' ,'instance'=>$course])
    @endsection
    @push('headerScripts')
        @vite(['Modules/Academy/resources/assets/js/app.js'])
    @endpush

</x-main::admin-editor-layout>
