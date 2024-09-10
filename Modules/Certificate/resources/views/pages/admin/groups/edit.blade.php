<x-main::admin-editor-layout :instance="$group" method="PATCH">
    @section('title' , __('edit :title',['title'=>__('group')]))))
    @section('header-description' , __("in this window you can edit the :title (:item)", ['title'=>__('group') , 'item'=>__('certificates')]))

    @section('formRoute',route('admin.certificates.groups.update', $group))

    @section('hero-start-section')

        <x-main::link-header :title="__(':title list',['title'=>__('groups')])" :href="route('admin.certificates.groups.index')"/>

    @endsection
    @section('hero-end-section')
        @can('certificate-delete')
            <x-main::link-delete :route="route('admin.certificates.groups.destroy' , $group)" title="{{$group->name}}"/>
        @endcan
    @endsection

    @section('main')
        <x-main::box class="">
            <div class="my-3">
                <x-main::input-label for="title" value="{{__('title')}}"/>
                <x-main::input-text id="title" class="block mt-1 w-full" type="text" name="title"
                                    :value="old('email') ?? $group->title"/>
                <x-main::input-error :messages="$errors->get('title')" class="mt-2"/>
            </div>
        </x-main::box>
    @endsection


    @section('aside')

    @endsection

</x-main::admin-editor-layout>
