<x-lareon::admin-editor-layout>
    @section('title', __('new :title',['title'=>__('course')]))
    @section('description', __('in this window you can create a new :title',['title'=>__('course')]))
    @section('formRoute', route('admin.academy.courses.store'))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.academy.courses.index')" :title="__('all :title',['title'=>__('courses')])" color="index"/>
    @endsection
    @section('form')
        <x-lareon::sections.title :value="old('title')" name="title" :placeholder="__('enter a unique :title',['title'=>__('title')])" :required="true"/>
        <x-lareon::sections.slug :value="old('slug')" name="slug" :placeholder="__('enter a unique :title',['title'=>__('slug')])" :required="true"/>

        <x-lareon::sections.textarea :title="__('excerpt')" name="excerpt" :placeholder="__('write a :title' ,['title'=>__('excerpt')])" :required="false" :open="false">{{old('excerpt')}}</x-lareon::sections.textarea>
        <x-lareon::sections.editor :title="__('body')" name="body" :placeholder="__('write a :title' ,['title'=>__('body')])" :required="false" rows="30" :open="true">{{old('body')}}</x-lareon::sections.editor>
        <div class="grid gap-6 md:grid-cols-2">
            <x-academy::sections.group :value="old('group_id')"/>
            <x-academy::sections.type :value="old('type')"/>
            <x-academy::sections.order :value="old('order')"/>
            <x-academy::sections.mentor :value="old('mentor' ,'برسا نوین رای')"/>
        </div>
        <x-lareon::box>
            <x-lareon::dynamic.single :title="__('chapters')" name="chapters" :value="old('chapters' ,$vacancy->chapters ?? [])" :required="false" :accordion="true"  :open="true" />
        </x-lareon::box>

        <x-seo::sections.instance-editor :value="old('seo')"/>
    @endsection
    @section('aside')
        <x-lareon::sections.image value="{{old('featured_image')}}" :title="__('featured image')" name="featured_image" />
        <x-lareon::sections.video value="{{old('video')}}" :title="__('video')" name="video" />
        <x-academy::sections.complete :value="old('is_completed')"/>
        <x-tag::sections.tag :value=" old('tags')"/>
        <x-lareon::sections.publish-status name="publish_status"/>
    @endsection

</x-lareon::admin-editor-layout>
