<x-lareon::admin-editor-layout>
    @section('title', __('new :title',['title'=>__('portfolio')]))
    @section('description', __('in this window you can create a new :title',['title'=>__('portfolio')]))
    @section('formRoute', route('admin.craft.groups.portfolios.store', $group))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.craft.groups.portfolios.index' ,$group)" :title="__('all :title',['title'=>__('portfolios')])" color="index"/>
    @endsection
    @section('form')
        <x-lareon::sections.title :value="old('title')" name="title" :placeholder="__('enter a unique :title',['title'=>__('title')])" :required="true"/>
        <x-lareon::sections.slug :value="old('slug')" name="slug" :placeholder="__('enter a unique :title',['title'=>__('slug')])" :required="true"/>

        <x-lareon::sections.editor :title="__('body')" name="body" :placeholder="__('write a :title' ,['title'=>__('body')])" :required="false" rows="30" :open="true">{{old('body')}}</x-lareon::sections.editor>
        <x-lareon::sections.text :title="__('url')" :value="old('url')" name="url" :placeholder="__('enter a :title',['title'=>__('url')])" :accordion="true" :required="false"/>

        <div class="grid gap-6 md:grid-cols-2">
            <x-lareon::sections.image :value="old('first_image')" :title="__('desktop image')" name="first_image" />
            <x-lareon::sections.image :value="old('second_image')" :title="__('mobile image')" name="second_image" />
            <x-lareon::sections.gallery :value="old('gallery')" :title="__('gallery')" name="gallery" />
            <x-lareon::sections.video :value="old('video')" :title="__('video')" name="video" />
        </div>
        <x-seo::sections.instance-editor :value="old('seo')"/>
    @endsection
    @section('aside')
        <x-lareon::sections.image :value="old('featured_image')" :title="__('featured image')" name="featured_image" />
        <x-craft::sections.type :value="old('type')"/>
        <x-lareon::sections.users :value="old('users_id')" :title="__('author')" title="author" name="user_id"/>

        <x-tag::sections.tag :value="old('tags')"/>
    @endsection

</x-lareon::admin-editor-layout>
