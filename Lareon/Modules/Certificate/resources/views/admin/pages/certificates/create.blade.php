<x-lareon::admin-editor-layout>
    @section('title', __('new :title',['title'=>__('certificate')]))
    @section('description', __('in this window you can create a new :title',['title'=>__('certificate')]))
    @section('formRoute', route('admin.certificates.store'))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.certificates.index')" :title="__('all :title',['title'=>__('certificates')])" color="index"/>
    @endsection
    @section('form')
        <x-lareon::sections.title :value="old('title')" name="title" :placeholder="__('enter a unique :title',['title'=>__('title')])" :required="true"/>
        <x-lareon::sections.editor :title="__('body')" name="body" :placeholder="__('write a :title' ,['title'=>__('body')])" :required="false" rows="30" :open="false">{{old('body')}}</x-lareon::sections.editor>

    @endsection
    @section('aside')
        <x-lareon::sections.image :value="old('featured_image')" size="600*400" :title="__('featured image')" name="featured_image" />
        <x-certificate::sections.certificate-group  :value="old('group_id')" :open="true"/>
    @endsection

</x-lareon::admin-editor-layout>
