<x-main::admin-editor-layout :instance="$value" method="PATCH">
@section('title',__('edit :title',['title'=>__('attribute')]))
@section('header-description',__('in this window you can see and edit the :title (:item)',['title'=>__('value'),'item'=>$value->value]))
@section('formRoute',route('admin.customers.attributes.values.update', [$attribute,$value]))
@section('hero-start-section')
    <x-main::link.header :href="route('admin.customers.attributes.values.index', $attribute)" :title="__('all :title',['title'=>__('values')])" />
@endsection
    @section('hero-end-section')
            <x-main::link.delete :route="route('admin.customers.attributes.values.destroy' , [$attribute,$value])" title="{{$value->value}}"/>
    @endsection

     @section('main')
     <x-main::box>
         <div class="my-3">
             <x-main::input.label for="value" value="{{__('value')}}"/>
             <x-main::input.text id="value" class="block mt-1 w-full" type="text" name="value" :value="old('value') ?? $value->value"/>
             <x-main::input.error :messages="$errors->get('value')" class="mt-2"/>
         </div>
     </x-main::box>

    @endsection


</x-main::admin-editor-layout>

