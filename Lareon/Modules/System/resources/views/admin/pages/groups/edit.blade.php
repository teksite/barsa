<x-lareon::admin-editor-layout type="update"  :instance="$group">
    @section('title', __('edit the :title',['title'=>__('group'). " ($group->title)"]))
    @section('description', __('in this window you can edit the :title' ,['title'=>__('group')]) . " ($solution->title)")
    @section('formRoute', route('admin.system.solutions.groups.update', [$solution ,$group]))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.system.solutions.groups.index' ,$solution)" :title="__('all :title',['title'=>__('groups')])" color="index"/>
    @endsection
    @section('header.end')
        @parent
        <x-lareon::link.delete :href="route('admin.system.solutions.groups.destroy', [$solution, $group])" can="admin.software.delete"/>
    @endsection
    @section('form')
        <x-lareon::sections.title :value="old('title') ?? $group->title" name="title" :placeholder="__('enter a unique :title',['title'=>__('title')])" :required="true"/>

        <x-lareon::sections.textarea :title="__('excerpt')" name="excerpt" :placeholder="__('write a :title' ,['title'=>__('excerpt')])" :required="false" :open="false">{{old('excerpt') ?? $group->excerpt}}</x-lareon::sections.textarea>

        <x-lareon::sections.editor :title="__('body')" name="body" :placeholder="__('write a :title' ,['title'=>__('body')])" :required="false" rows="30" :open="true">{{old('body') ?? $group->body}}</x-lareon::sections.editor>

    @endsection

    @section('aside')
        <x-lareon::sections.image :value="old('featured_image') ?? $group->featured_image" :title="__('featured image')" name="featured_image" />
        <x-lareon::sections.image :value="old('icon') ?? $group->icon" :title="__('icon')" name="icon" size="200*200"/>
    @endsection
</x-lareon::admin-editor-layout>
