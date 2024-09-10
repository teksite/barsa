<x-admin-editor-layout :instance="$user" method="PATCH">
    @section('title' , __('edit :title',['title'=>__('course')]))))
    @section('header-description' , __("in this window you can edit the :title (:item)", ['title'=>__('related courses') , 'item'=>$user->name]))

    @section('formRoute',route('admin.users.courses.update', $user))

    @section('hero-start-section')
        <a href="{{route('admin.users.index')}}" class="regular">
            {{__('all')}}
        </a>
    @endsection
    @section('hero-end-section')  @endsection

    @section('main')
        @include('academy::layouts.admin.sections.courses' ,['open'=>'true','instance'=>$user])

    @endsection
    @section('aside')


    @endsection
    @push('headerScripts')
        @vite(['Modules/Academy/resources/assets/js/admin-academy'])
    @endpush
</x-admin-editor-layout>

