<x-main::admin-editor-layout :instance="$user" method="PATCH">
    @section('title' , __('edit :title',['title'=>__('user')]))
    @section('header-description',__('in this window you can see and edit the :title (:item)',['title'=>__('related courses'),'item'=>$user->name]))
    @section('formRoute',route('admin.academy.users.update', $user))
    @section('hero-start-section')
        <x-main::link.header :title="__(':title list',['title'=>__('users')])" :href="route('admin.academy.users.index')"/>
        <x-main::link.header :title="__(':title list',['title'=>__('roles')])" :href="route('admin.academy.roles.index')"/>
    @endsection
    @section('main')
        @include('academy::layouts.admin.sections.get-courses' ,['open'=>'true','instance'=>$user])
    @endsection
    @push('headerScripts')
        @vite(['Modules/Academy/resources/assets/js/app.js'])
    @endpush

</x-main::admin-editor-layout>


