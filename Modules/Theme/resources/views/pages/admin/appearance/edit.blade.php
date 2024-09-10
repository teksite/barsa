<x-main::admin-editor-layout method="PATCH">
    @section('title' , __('edit :title',['title'=>__('theme')]))))
    @section('header-description' , __("in this window you can edit the :title", ['title'=>__('theme')]))

    @section('formRoute',route('admin.appearance.theme.update'))

   @section('main')
        @include('theme::layouts.admin.sections.banner')
        @include('theme::layouts.admin.sections.customers')
        @include('theme::layouts.admin.sections.solutions')
    @endsection



    @section('aside')

    @endsection

</x-main::admin-editor-layout>
