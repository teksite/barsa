<x-lareon::admin-editor-layout>
    @section('title', __('new :title',['title'=>__('catalog')]))
    @section('description', __('in this window you can create a new :title',['title'=>__('catalog')]))
    @section('formRoute', route('admin.catalogs.store'))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.catalogs.index')" :title="__('all :title',['title'=>__('catalogs')])" color="index"/>
    @endsection
    @section('form')
        <x-lareon::sections.title :value="old('title')" name="title" :placeholder="__('enter a unique :title',['title'=>__('title')])" :required="true"/>
        <x-lareon::sections.textarea :title="__('excerpt')" name="excerpt" :placeholder="__('write a :title' ,['title'=>__('excerpt')])" :accordion="false" :required="false" :open="false">{{old('excerpt')}}</x-lareon::sections.textarea>
        <x-lareon::box>
            <x-lareon::sections.text dir="ltr" :value="old('file')" :title="__('file')" name="file" />
        </x-lareon::box>
    @endsection
    @section('aside')
        <x-lareon::sections.image :value="old('featured_image')" size="600*400" :title="__('featured image')" name="featured_image" />

    @endsection

</x-lareon::admin-editor-layout>
