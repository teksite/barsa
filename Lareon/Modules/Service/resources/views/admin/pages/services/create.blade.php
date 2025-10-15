<x-lareon::admin-editor-layout>
    @section('title', __('new :title',['title'=>__('service')]))
    @section('description', __('in this window you can create a new :title',['title'=>__('service')]))
    @section('formRoute', route('admin.services.store'))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.services.index')" :title="__('all :title',['title'=>__('services')])" color="index"/>
    @endsection
    @section('form')
        <x-lareon::sections.title :value="old('title')" name="title" :placeholder="__('enter a unique :title',['title'=>__('title')])" :required="true"/>
        <x-lareon::sections.slug :value="old('slug')" name="slug" :placeholder="__('enter a unique :title',['title'=>__('slug')])" :required="true"/>

        <x-lareon::sections.textarea :title="__('excerpt')" name="excerpt" :placeholder="__('write a :title' ,['title'=>__('excerpt')])" :required="false" :open="false">{{old('excerpt')}}</x-lareon::sections.textarea>
        <x-lareon::sections.editor :title="__('introduction')" name="introduction" :placeholder="__('write a :title' ,['title'=>__('introduction')])" :required="false" rows="30" :open="true">{{old('introduction')}}</x-lareon::sections.editor>
        <x-lareon::sections.editor :title="__('body')" name="body" :placeholder="__('write a :title' ,['title'=>__('body')])" :required="false" rows="30" :open="false">{{old('body')}}</x-lareon::sections.editor>
        <x-lareon::dynamic.content :title="__('features')" name="features" :placeholder="__('write a :title' ,['title'=>__('feature')])" :value="old('features' )"/>
        <x-lareon::dynamic.content :title="__('callouts')" name="callouts" :placeholder="__('write a :title' ,['title'=>__('feature')])" :value="old('features' )"/>
        <x-team::sections.teams :value="old('team_id')"/>

        <x-seo::sections.instance-editor :value="old('seo')"/>
    @endsection
    @section('aside')
        <x-lareon::sections.image value="{{old('featured_image')}}" :title="__('featured image')" name="featured_image" />
        <x-lareon::sections.image value="{{old('banner')}}" :title="__('banner')" name="banner" />
        <x-lareon::sections.template :value="old('template')" :accordion="true" path="pages/services/templates"/>
        <x-craft::sections.groups :value="old('group_id')"/>

        <x-tag::sections.tag :value="old('tags')"/>
    @endsection

</x-lareon::admin-editor-layout>
