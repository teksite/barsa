<x-main::admin-editor-layout :instance="$value" method="PATCH">
    @section('title' , __('edit :title',['title'=>__('value')]))))
    @section('header-description' , __("in this window you can edit the :title (:item)", ['title'=>__('value') . " $value->value " , 'item'=>$attribute->title]))

    @section('formRoute',route('admin.customers.attributes.values.update', [$attribute, $value]))

    @section('hero-start-section')
        <x-main::link-header :title="__(':title list',['title' =>__('values')])" :href="route('admin.customers.attributes.values.index' ,$attribute)"/>
    @endsection
    @section('hero-end-section')
        @can('customer-edit')
            <x-main::link-delete :route="route('admin.customers.attributes.values.destroy' ,[$attribute, $value])" title="{{$value->value}}"/>
        @endcan
    @endsection

    @section('main')
        <x-main::box class="my-3">
            <x-main::input-label for="value" value="{{__('value')}}"/>
            <x-main::input-text id="value" class="block mt-1 w-full" type="text" name="value" :value="old('value') ?? $value->value "/>
            <x-main::input-error :messages="$errors->get('value')" class="mt-2"/>
        </x-main::box>
    @endsection

    @section('aside')

    @endsection

</x-main::admin-editor-layout>
