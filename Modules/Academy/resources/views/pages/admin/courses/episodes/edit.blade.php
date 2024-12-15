<x-main::admin-editor-layout :instance="$episode" method="PATCH">
    @section('title',__('edit :title',['title'=>__('episode')]))
    @section('header-description',__('in this window you can see and edit the :title (:item)',['title'=>__('episode'),'item'=>$course->title . ' - ' . $episode->title]))
    @section('formRoute',route('admin.academy.courses.episodes.update', compact('course','episode')))
    @section('hero-start-section')
        <x-main::link.header :href="route('admin.academy.courses.episodes.create', $course)" :title="__('new :title',['title'=>__('episode')])" />
        <x-main::link.header :href="route('admin.academy.courses.episodes.index' , $course)" :title="__('all :title',['title'=>__('episodes')])" />
    @endsection
    @section('hero-end-section')
        @can('course-delete')
            <x-main::link.delete :route="route('admin.academy.courses.episodes.destroy' , compact('course','episode'))" title="{{$episode->title}}"/>
        @endcan
    @endsection
    @section('top')
        @include('main::layouts.admin.sections.title' ,['instance'=>$episode])
        @include('main::layouts.admin.sections.slug' ,['instance'=>$episode])
    @endsection
    @section('main')
        @include('main::layouts.admin.sections.text',['name'=>'excerpt' ,'column'=>'excerpt' ,'title'=>__('excerpt') , 'instance'=>$episode])
        @include('main::layouts.admin.sections.text-editor',['name'=>'body' ,'column'=>'body' ,'title'=>__('body') , 'instance'=>$episode])
        @include('academy::layouts.admin.sections.video-file' ,['open'=>'true' , 'instance'=>$episode])


        <section class="grid gap-6 md:grid-cols-3 items-start">
            @include('academy::layouts.admin.sections.chapter' ,['open'=>'true' ,'instance'=>$course , 'item'=>$episode])
            @include('academy::layouts.admin.sections.order' ,['open'=>'true' , 'instance'=>$episode])
            @include('academy::layouts.admin.sections.type' ,['open'=>'true' , 'instance'=>$episode])
        </section>

        <section class="grid gap-6 md:grid-cols-2 items-start">
            @include('academy::layouts.admin.sections.get-courses' ,['open'=>'true' , 'instance'=>$episode])
            @include('academy::layouts.admin.sections.get-episodes' ,['open'=>'true' , 'instance'=>$episode])
        </section>

        @include('main::layouts.admin.sections.seo',['instance'=>$episode])
    @endsection
    @section('aside')
        @include('main::layouts.admin.sections.image',['open'=>'true', 'name'=>'featured_image', 'title'=>'featured_image', 'column'=>'featured_image' , 'instance'=>$episode])
        @include('main::layouts.admin.sections.tags',['open'=>'false' , 'instance'=>$episode])
        @include('main::layouts.admin.sections.publish-status',['open'=>'false' , 'instance'=>$episode])
    @endsection
    @push('headerScripts')
        @vite(['Modules/Academy/resources/assets/js/app.js'])
    @endpush

</x-main::admin-editor-layout>
