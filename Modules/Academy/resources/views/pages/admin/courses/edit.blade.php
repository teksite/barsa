<x-main::admin-editor-layout :instance="$course" method="PATCH">
    @section('title' , __('edit :title',['title'=>__('course')]))))
    @section('header-description' , __("in this window you can edit the :title (:item)", ['title'=>__('course') , 'item'=>$course->title]))

    @section('formRoute',route('admin.courses.update', $course))

    @section('hero-start-section')
        <x-main::link-header :title="__(':title list',['title'=>__('course')])" :href="route('admin.courses.index')"/>
        <x-main::link-header :title="__(':title list',['title'=>__('episodes')])" :href="route('admin.courses.episodes.index',$course)"/>
    @can('course-create')
            <x-main::link-header :title="__('new :title',['title'=>__('course')])" :href="route('admin.courses.create')"/>
        @endcan
    @endsection
    @section('hero-end-section')
        @can('course-delete')
            <x-main::link-delete :route="route('admin.courses.destroy' , $course)" title="{{$course->name}}"/>
        @endcan
    @endsection

    @section('top')
        @include('main::layouts.admin.sections.title',['instance'=>$course])
        @include('main::layouts.admin.sections.slug',['instance'=>$course])
    @endsection

    @section('main')
        @include('main::layouts.admin.sections.text-editor', ['instance'=>$course])
        <section class="grid gap-6 md:grid-cols-2 lg:grid-cols-2 xl:grid-cols-4 items-start">
            @include('academy::layouts.admin.sections.group' ,['open'=>'true' , 'instance'=>$course])
            @include('academy::layouts.admin.sections.order' ,['open'=>'true' , 'instance'=>$course])
            @include('academy::layouts.admin.sections.type' ,['open'=>'true' , 'instance'=>$course])
            @include('academy::layouts.admin.sections.mentor' ,['open'=>'true' , 'instance'=>$course])
        </section>



        @include('academy::layouts.admin.sections.chapter-maker' ,['open'=>'true', 'instance'=>$course])
        @include('main::layouts.admin.sections.text' ,['open'=>'false' , 'name'=>'excerpt','column'=>'excerpt','title'=>'excerpt' , 'instance'=>$course])
        @include('main::layouts.admin.sections.seo' , ['instance'=>$course])
    @endsection


    @section('aside')
        @include('main::layouts.admin.sections.image' ,['open'=>'true' , 'column'=>'featured_image','title'=>'featured image' , 'instance'=>$course])


        @include('academy::layouts.admin.sections.complete' ,['open'=>'true' , 'instance'=>$course])
        @include('main::layouts.admin.sections.tag' ,['open'=>'true' , 'title'=>'tags' , 'instance'=>$course])
        @include('main::layouts.admin.sections.publish-status' ,['open'=>'true' , 'title'=>__('status') , 'instance'=>$course])

    @endsection

</x-main::admin-editor-layout>
