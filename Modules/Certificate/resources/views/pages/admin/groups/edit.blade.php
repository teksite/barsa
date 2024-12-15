<x-main::admin-editor-layout :instance="$group" method="PATCH">
@section('title',__('edit :title',['title'=>__('group')]))
@section('header-description',__('in this window you can see and edit the :title (:item)',['title'=>__('group'),'item'=>$group->title]))
@section('formRoute',route('admin.certificates.groups.update', $group))
@section('hero-start-section')
    <x-main::link.header :href="route('admin.certificates.groups.index')" :title="__('all :title',['title'=>__('groups')])" />
@endsection
    @section('hero-end-section')
            <x-main::link.delete :route="route('admin.certificates.groups.destroy' , $group)" title="{{$group->title}}"/>
    @endsection

     @section('main')
     <x-main::box>
         <div class="my-3">
             <x-main::input.label for="title" value="{{__('title')}}"/>
             <x-main::input.text id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title') ?? $group->title"/>
             <x-main::input.error :messages="$errors->get('title')" class="mt-2"/>
         </div>
     </x-main::box>

    @endsection


</x-main::admin-editor-layout>

