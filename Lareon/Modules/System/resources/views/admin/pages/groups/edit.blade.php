<x-lareon::admin-editor-layout type="update"  :instance="$groups">
    @section('title', __('edit the :title',['title'=>__('tag'). " ($groups->title)"]))
    @section('description', __('in this window you can edit the :title' ,['title'=>__('tag') . " ($groups->title)"]) . " ($solution->title)")
    @section('formRoute', route('admin.system.solutions.groups.update', [$solution ,$groups]))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.system.solutions.groups.index' ,$solution)" :title="__('all :title',['title'=>__('tags')])" color="index"/>
    @endsection
    @section('header.end')
        @parent
        <x-lareon::link.delete :href="route('admin.system.solutions.groups.destroy', [$solution, $groups])" can="admin.software.delete"/>
    @endsection
    @section('form')
        <x-lareon::box>
            <x-lareon::sections.text :value="$groups->title" :title="__('title')" name="title" :placeholder="__('enter a unique :title',['title'=>__('title')])" :required="true"/>
        </x-lareon::box>
    @endsection
</x-lareon::admin-editor-layout>
