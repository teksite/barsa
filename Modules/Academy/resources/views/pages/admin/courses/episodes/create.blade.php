<x-main::admin-editor-layout>
    @section('title' , __('new :title',['title'=>__('episode')]))))
    @section('formRoute',route('admin.courses.episodes.store',$course))
    @section('header-description' , __("in this window you create a new :title for :item" , ["title"=>__('episode') ,"item"=>$course->title]))


    @section('hero-start-section')
        <x-main::link-header :title="__(':title list',['title'=>__('episodes')])" :href="route('admin.courses.episodes.index',$course)"/>
    @endsection

    @section('hero-end-section') @endsection

    @section('top')
        @include('main::layouts.admin.sections.title')
        @include('main::layouts.admin.sections.slug')
    @endsection

    @section('main')
        @include('main::layouts.admin.sections.text-editor')
        @include('academy::layouts.admin.sections.video-file' ,['open'=>'true'])

        <section class="grid gap-6 md:grid-cols-3 items-start">
            @include('academy::layouts.admin.sections.chapter' ,['open'=>'true' ,'course'=>$course])
            @include('academy::layouts.admin.sections.order' ,['open'=>'true'])
            @include('academy::layouts.admin.sections.type' ,['open'=>'true'])
        </section>

                <section class="grid gap-6 md:grid-cols-2 items-start">
                        @include('academy::layouts.admin.sections.courses' ,['open'=>'true'])
                        @include('academy::layouts.admin.sections.episodes' ,['open'=>'true'])
                </section>

        @include('main::layouts.admin.sections.text' ,['open'=>'false' , 'name'=>'excerpt','column'=>'excerpt','title'=>'excerpt',])
        @include('main::layouts.admin.sections.seo')
    @endsection


    @section('aside')
        @include('main::layouts.admin.sections.image' ,['open'=>'true' , 'column'=>'featured_image','title'=>'featured image',])
        @include('main::layouts.admin.sections.tag' ,['open'=>'true' , 'title'=>'tags',])
        @include('main::layouts.admin.sections.publish-status' ,['open'=>'true' , 'title'=>__('status'),])

    @endsection

    @push('headerScripts')
        @vite(['Modules/Academy/resources/assets/js/admin-academy.js'])
    @endpush

</x-main::admin-editor-layout>
