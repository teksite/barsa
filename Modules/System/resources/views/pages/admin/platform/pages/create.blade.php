<x-admin-editor-layout>
    @section('title' , __('new :title',['title'=>__('page')]))))
    @section('formRoute',route('admin.platforms.platformPages.store'))
    @section('header-description' , __("in this window you create a new :title" , ["title"=>__('page')]))


    @section('hero-start-section')
        <a href="{{route('admin.platforms.platformPages.index')}}" class="regular">
            {{__('all')}}
        </a>
    @endsection
    @section('hero-end-section') @endsection

    @section('top')
        @include('main::layouts.admin.layouts.sections.title')
        @include('main::layouts.admin.layouts.sections.slug')
    @endsection

    @section('main')
        @include('main::layouts.admin.layouts.sections.text-editor')
        @include('main::layouts.admin.layouts.sections.text' ,['open'=>'false' , 'name'=>'excerpt','column'=>'excerpt','title'=>'excerpt',])
        @include('main::layouts.admin.layouts.sections.seo')
    @endsection


    @section('aside')
        @include('main::layouts.admin.layouts.sections.image' ,['open'=>'true' , 'column'=>'featured_image','title'=>'featured image',])
        @include('main::layouts.admin.layouts.sections.image' ,['open'=>'true' , 'column'=>'banner','title'=>'banner',])

        @include('software::layouts.admin.sections.template' ,['open'=>'true','folder'=>'platform',])

    @endsection

</x-admin-editor-layout>
