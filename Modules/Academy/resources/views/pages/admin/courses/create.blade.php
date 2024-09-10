<x-main::admin-editor-layout>
    @section('title' , __('new :title',['title'=>__('course')]))))
    @section('formRoute',route('admin.courses.store'))
    @section('header-description' , __("in this window you create a new :title" , ["title"=>__('course')]))


    @section('hero-start-section')
        <x-main::link-header :title="__(':title list',['title'=>__('courses')])" :href="route('admin.courses.index')"/>
    @endsection
    @section('hero-end-section')

    @endsection

    @section('top')
        @include('main::layouts.admin.sections.title')
        @include('main::layouts.admin.sections.slug')
    @endsection

    @section('main')
        @include('main::layouts.admin.sections.text-editor')
        <section class="grid gap-6 md:grid-cols-2 lg:grid-cols-2 xl:grid-cols-4 items-start">
            @include('academy::layouts.admin.sections.group' ,['open'=>'true'])
            @include('academy::layouts.admin.sections.order' ,['open'=>'true'])
            @include('academy::layouts.admin.sections.type' ,['open'=>'true'])
            @include('academy::layouts.admin.sections.mentor' ,['open'=>'true'])
        </section>


        @include('academy::layouts.admin.sections.chapter-maker' ,['open'=>'true'])

        @include('main::layouts.admin.sections.text' ,['open'=>'false' , 'name'=>'excerpt','column'=>'excerpt','title'=>'excerpt',])
        @include('main::layouts.admin.sections.seo')
    @endsection


    @section('aside')
        @include('main::layouts.admin.sections.image' ,['open'=>'true' , 'column'=>'featured_image','title'=>'featured image',])


        @include('academy::layouts.admin.sections.complete' ,['open'=>'true'])
        @include('main::layouts.admin.sections.tag' ,['open'=>'true' , 'title'=>'tags',])
        @include('main::layouts.admin.sections.publish-status' ,['open'=>'true' , 'title'=>__('status'),])

    @endsection

</x-main::admin-editor-layout>
