<x-main::admin-editor-layout :instance="$group" method="PATCH">
    @section('title' , __('edit :title',['title'=>__('group')]))
    @section('header-description' , __("in this window you can edit the :title (:item)", ['title'=>__('group') , 'item'=>$solution->title]))

    @section('formRoute',route('admin.solutions.groups.update',[$solution, $group]))

    @section('hero-start-section')
        <x-main::link-header :title="__(':title list',['title' =>__('groups')])" :href="route('admin.solutions.groups.index' , $solution)"/>
    @endsection
    @section('hero-end-section')
        @can('software-edit')
            <x-main::link-delete :route="route('admin.solutions.groups.destroy' , [$solution ,$group])" title="{{$group->title}}"/>
        @endcan
    @endsection

    @section('main')
        <x-main::box class="grid gap-6 md:grid-cols-2">
            <div class="my-3">
                <x-main::input-label for="title" value="{{__('title')}}"/>
                <x-main::input-text id="title" class="block mt-1 w-full" type="text" name="title"
                                    :value="old('title') ?? $group->title"/>
                <x-main::input-error :messages="$errors->get('title')" class="mt-2"/>
            </div>
        </x-main::box>

        @include('main::layouts.admin.sections.text-editor',['instance'=>$group])

    @endsection
    @section('aside')
        @include('main::layouts.admin.sections.image' ,['open'=>'true' ,'name'=>'featured_image', 'column'=>'featured_image','title'=>'featured image','instance'=>$group])
        @include('main::layouts.admin.sections.image' ,['open'=>'true' ,'name'=>'icon' ,'column'=>'icon','title'=>'icon','instance'=>$group])
    @endsection

</x-main::admin-editor-layout>
