<x-lareon::admin-editor-layout type="update"  :instance="$testimonial">
    @section('title', __('edit the :title',['title'=>__('testimonial') . " ($testimonial->name)"]))
    @section('description', __('in this window you can edit the :title' ,['title'=>__('testimonial') . " ($testimonial->name)"]))

    @section('formRoute', route('admin.testimonials.update', $testimonial))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.testimonials.index')" :title="__('all :title',['title'=>__('testimonials')])" color="index"/>
        <x-lareon::link.btn-outline :href="route('admin.testimonials.create')" :title="__('new :title',['title'=>__('testimonials')])" color="create" can="admin.testimonial.create"/>
    @endsection
    @section('header.end')
        @parent
            <x-lareon::link.delete :href="route('admin.testimonials.destroy', $testimonial)" can="admin.testimonial.delete"/>
    @endsection
    @section('form')
        <x-lareon::sections.text :value="old('name' , $testimonial->name)" :title="__('name')" name="name" :placeholder="__('write a unique :title',['title'=>__('name')])" :required="true"/>
        <x-lareon::sections.textarea :title="__('description')" name="description" :placeholder="__('write a :title' ,['title'=>__('description')])" :required="true" rows="30" :accordion="false">{{old('description' ,$testimonial->description)}}</x-lareon::sections.textarea>
        <x-lareon::sections.text :value="old('position', $testimonial->position)" :title="__('position')" name="position" :placeholder="__('write a unique :title',['title'=>__('position')])" :required="false"/>




    @endsection
    @section('aside')
        <x-lareon::sections.image value="{{old('featured_image') ?? $testimonial->featured_image}}" :title="__('featured image')" name="featured_image" />
        <x-testimonial::sections.genders :value="old('gender' , $testimonial->gender)" />


    @endsection
</x-lareon::admin-editor-layout>
