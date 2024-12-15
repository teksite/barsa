<x-main::admin-editor-layout :instance="$group" method="PATCH">
@section('title',__('edit :title',['title'=>__('group')]))
@section('header-description',__('in this window you can see and edit the :title (:item)',['title'=>__('group'),'item'=>$group->title]))
@section('formRoute',route('admin.academy.groups.update', $group))
@section('hero-start-section')
    <x-main::link.header :href="route('admin.academy.groups.index')" :title="__('all :title',['title'=>__('groups')])" />
@endsection
    @section('hero-end-section')
            <x-main::link.delete :route="route('admin.academy.groups.destroy' , $group)" title="{{$group->title}}"/>
    @endsection

     @section('main')
     <x-main::box>
         <div class="my-3">
             <x-main::input.label for="title" value="{{__('title')}}"/>
             <x-main::input.text id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title') ?? $group->title"/>
             <x-main::input.error :messages="$errors->get('title')" class="mt-2"/>
         </div>
         <div class="my-3">
             @include('main::layouts.admin.sections.text-editor',['name'=>'body' ,'column'=>'body' ,'title'=>__('body'),'instance'=>$group ,'accordion'=>false])
         </div>
     </x-main::box>

    @endsection
    @section('aside')
        @include('main::layouts.admin.sections.image',['open'=>'true', 'name'=>'icon', 'title'=>'icon', 'column'=>'icon','instance'=>$group])


    @endsection


</x-main::admin-editor-layout>

