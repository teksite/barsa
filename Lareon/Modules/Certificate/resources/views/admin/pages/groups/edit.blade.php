<x-lareon::admin-editor-layout type="update"  :instance="$group">
    @section('title', __('edit the :title',['title'=>__('certificate'). " ($group->title)"]))
    @section('description', __('in this window you can edit the :title' ,['title'=>__('certificate') . " ($group->title)"]))
    @section('formRoute', route('admin.certificates.groups.update', $group))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.certificates.groups.index')" :title="__('all :title',['title'=>__('certificates')])" color="index"/>
    @endsection
    @section('header.end')
        @parent
        <x-lareon::link.delete :href="route('admin.certificates.groups.destroy', $group)" can="admin.certificate.delete"/>
    @endsection
    @section('form')
        <x-lareon::box>
            <x-lareon::sections.text :value="$group->title" :title="__('title')" name="title" :placeholder="__('enter a unique :title',['title'=>__('title')])" :required="true"/>
        </x-lareon::box>
    @endsection
</x-lareon::admin-editor-layout>
