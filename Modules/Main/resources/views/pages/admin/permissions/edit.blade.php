<x-main::admin-editor-layout :instance="$permission" method="PATCH">
    @section('title' , __('edit :title',['title'=>__('permission')]))))
    @section('header-description' , __("in this window you can edit the :title (:item)", ['title'=>__('permission') , 'item'=>$permission->title]))

    @section('formRoute',route('admin.permissions.update', $permission))

    @section('hero-start-section')
        <x-main::link-header :title="__('all :title',['title' =>__('permissions')])" :href="route('admin.permissions.index')"/>
        @can('permission-create')
            <x-main::link-header :title="__('new :title',['title' =>__('permission')])" :href="route('admin.permissions.create')"/>
        @endcan
    @endsection
    @section('hero-end-section')
        @can('permission-delete')
            <x-main::link-delete :route="route('admin.permissions.destroy' , $permission)" title="{{$permission->name}}"/>
        @endcan
    @endsection
    @section('main')
        <x-main::box class="grid gap-6 md:grid-cols-2">
            <div class="my-3">
                <x-main::input-label for="title" value="{{__('title')}}"/>
                <x-main::input-text id="title" class="block mt-1 w-full" type="text" name="title"
                                    :value="old('title') ?? $permission->title"/>
                <x-main::input-error :messages="$errors->get('title')" class="mt-2"/>
            </div>

            <div class="my-3">
                <x-main::input-label for="description" value="{{__('description')}}"/>
                <x-main::input-text id="description" class="block mt-1 w-full" type="text" name="description"
                                    :value="old('description') ?? $permission->description"/>
                <x-main::input-error :messages="$errors->get('description')" class="mt-2"/>
            </div>
        </x-main::box>
    @endsection


    @section('aside')

    @endsection

</x-main::admin-editor-layout>
