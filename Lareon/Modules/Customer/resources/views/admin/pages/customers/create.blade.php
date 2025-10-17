<x-lareon::admin-editor-layout>
    @section('title', __('new :title',['title'=>__('customer')]))
    @section('description', __('in this window you can create a new :title',['title'=>__('customer')]))
    @section('formRoute', route('admin.customers.store'))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.customers.index')" :title="__('all :title',['title'=>__('customers')])" color="index"/>
    @endsection
    @section('form')
        <x-lareon::sections.title :value="old('title')" name="title" :placeholder="__('enter a unique :title',['title'=>__('title')])" :required="true"/>
        <x-lareon::sections.slug :value="old('slug')" name="slug" :placeholder="__('enter a unique :title',['title'=>__('slug')])" :required="true"/>

        <x-lareon::sections.textarea :title="__('excerpt')" name="excerpt" :placeholder="__('write a :title' ,['title'=>__('excerpt')])" :required="false" :open="false">{{old('excerpt')}}</x-lareon::sections.textarea>
        <x-lareon::sections.editor :title="__('body')" name="body" :placeholder="__('write a :title' ,['title'=>__('body')])" :required="false" rows="30" :open="true">{{old('body')}}</x-lareon::sections.editor>
        <x-lareon::sections.textarea :title="__('quote')" name="quote" :placeholder="__('write a :title' ,['title'=>__('quote')])" :required="false" :open="false">{{old('quote')}}</x-lareon::sections.textarea>
        <x-customer::sections.active-status :value="old('active' , 0)" />
        <x-customer::sections.attribute :value="old('attributes' ,[])" />

        <x-seo::sections.instance-editor :value="old('seo')"/>
    @endsection
    @section('aside')
        <x-lareon::sections.image :value="old('featured_image')" size="600*400" :title="__('featured image')" name="featured_image" />
        <x-lareon::sections.image :value="old('icon')" size="200*200" :title="__('icon')" name="icon" />
        <x-lareon::sections.video value="{{old('video')}}" :title="__('video')" name="video" />

        <x-tag::sections.tag :value="old('tags')"/>
    @endsection

</x-lareon::admin-editor-layout>
