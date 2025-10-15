<x-lareon::admin-editor-layout type="update"  :instance="$skill">
    @section('title', __('edit the :title',['title'=>__('skill'). " ($skill->title)"]))
    @section('description', __('in this window you can edit the :title' ,['title'=>__('skill') . " ($skill->title)"]))
    @section('formRoute', route('admin.skills.update', $skill))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.skills.index')" :title="__('all :title',['title'=>__('skills')])" color="index"/>
    @endsection
    @section('header.end')
        @parent
        <x-lareon::link.delete :href="route('admin.skills.destroy', $skill)" can="admin.skill.delete"/>
    @endsection
    @section('form')
        <x-lareon::box>
            <x-lareon::sections.text :value="$skill->title" :title="__('title')" name="title" :placeholder="__('enter a unique :title',['title'=>__('title')])" :required="true"/>
        </x-lareon::box>
    @endsection
    @section('aside')
        <x-lareon::sections.image value="{{old('logo', $skill->logo)}}" :title="__('logo')" name="logo" />
    @endsection
</x-lareon::admin-editor-layout>
