<x-lareon::admin-editor-layout>
    @section('title', __('new :title',['title'=>__('vacancy')]))
    @section('description', __('in this window you can create a new :title',['title'=>__('vacancy')]))
    @section('formRoute', route('admin.employments.vacancies.store'))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.employments.vacancies.index')" :title="__('all :title',['title'=>__('vacancies')])" color="index"/>
    @endsection
    @section('form')
        <x-lareon::sections.title :value="old('title')" name="title" :placeholder="__('enter a unique :title',['title'=>__('title')])" :required="true"/>
        <x-lareon::sections.editor :title="__('body')" name="body" :placeholder="__('write a :title' ,['title'=>__('body')])" :required="false" rows="30" :open="true">{{old('body')}}</x-lareon::sections.editor>
        <x-lareon::dynamic.single :title="__('requirements')" name="requirements" :value="old('requirements' ,[])" :required="false" :accordion="true"  :open="false" />
        <x-lareon::dynamic.single :title="__('advantages')" name="advantages" :value="old('advantages' ,[])" :required="false" :accordion="true"  :open="false" />
        <x-seo::sections.instance-editor :value="old('seo')" :sitemap="false"/>

    @endsection
    @section('aside')
        <x-lareon::sections.image value="{{old('featured_image')}}" :title="__('featured image')" name="featured_image" />
        <x-tag::sections.tag :value="old('tags')"/>
        <x-employment::sections.vacancy-status :value="old('status')" />
    @endsection

</x-lareon::admin-editor-layout>
