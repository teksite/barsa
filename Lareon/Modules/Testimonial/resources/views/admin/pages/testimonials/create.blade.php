<x-lareon::admin-editor-layout>
    @section('title', __('new :title',['title'=>__('testimonial')]))
    @section('description', __('in this window you can create a new :title',['title'=>__('testimonial')]))
    @section('formRoute', route('admin.testimonials.store'))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.testimonials.index')" :title="__('all :title',['title'=>__('testimonials')])" color="index"/>
    @endsection
    @section('form')
        <x-lareon::sections.text :value="old('name')" :title="__('name')" name="name" :placeholder="__('write a unique :title',['title'=>__('name')])" :required="true"/>
        <x-lareon::sections.textarea :title="__('description')" name="description" :placeholder="__('write a :title' ,['title'=>__('description')])" :required="true" rows="30" :accordion="false">{{old('description')}}</x-lareon::sections.textarea>
        <x-lareon::sections.text :value="old('position')" :title="__('position')" name="position" :placeholder="__('write a unique :title',['title'=>__('position')])" :required="false"/>

    @endsection
    @section('aside')
        <x-lareon::sections.image value="{{old('featured_image')}}" :title="__('featured image')" name="featured_image" />
        <x-testimonial::sections.genders :value="old('gender')" />

    @endsection

</x-lareon::admin-editor-layout>
