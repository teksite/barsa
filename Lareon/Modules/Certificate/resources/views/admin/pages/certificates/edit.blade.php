<x-lareon::admin-editor-layout type="update"  :instance="$certificate">
    @section('title', __('edit the :title',['title'=>__('certificate') . " ($certificate->title)"]))
    @section('description', __('in this window you can edit the :title' ,['title'=>__('certificate') . " ($certificate->title)"]))

    @section('formRoute', route('admin.certificates.update', $certificate))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.certificates.index')" :title="__('all :title',['title'=>__('certificates')])" color="index"/>
        <x-lareon::link.btn-outline :href="route('admin.certificates.create')" :title="__('new :title',['title'=>__('certificates')])" color="create" can="admin.blog.certificate.create"/>
    @endsection
    @section('header.end')
        @parent
            <x-lareon::link.delete :href="route('admin.certificates.destroy', $certificate)" can="admin.blog.certificate.delete"/>
    @endsection
    @section('form')
        <x-lareon::sections.title :value="old('title') ?? $certificate->title" name="title" :placeholder="__('enter a unique :title',['title'=>__('title')])" :required="true"/>

        <x-lareon::sections.editor :title="__('body')" name="body" :placeholder="__('write a :title' ,['title'=>__('body')])" :required="false" rows="30" :open="true">{{old('body') ?? $certificate->body}}</x-lareon::sections.editor>


    @endsection
    @section('aside')
        <x-lareon::sections.image value="{{old('featured_image') ?? $certificate->featured_image}}" :title="__('featured image')" name="featured_image" />
        <x-certificate::sections.certificate-group  :value="old('group_id' ,$certificate->group_id )" :open="true"/>

    @endsection
</x-lareon::admin-editor-layout>
