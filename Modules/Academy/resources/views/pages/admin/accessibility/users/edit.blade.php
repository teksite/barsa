<x-main::admin-editor-layout :instance="$user" method="PATCH">
    @section('title' , __('edit :title',['title'=>__('user')]))))
    @section('header-description' , __("in this window you can edit the :title (:item)", ['title'=>__('related courses') , 'item'=>$user->name]))

    @section('formRoute',route('admin.courses.users.update', $user))

    @section('hero-start-section')
        <x-main::link-header :title="__(':title list',['title'=>__('users')])" :href="route('admin.courses.users.index')"/>

    @endsection
    @section('hero-end-section')  @endsection

    @section('main')
        @include('academy::layouts.admin.sections.courses' ,['open'=>'true','instance'=>$user])
    @endsection
    @section('aside')


    @endsection
    @push('headerScripts')
        @vite(['Modules/Academy/resources/assets/js/admin-academy.js'])
    @endpush
</x-main::admin-editor-layout>

