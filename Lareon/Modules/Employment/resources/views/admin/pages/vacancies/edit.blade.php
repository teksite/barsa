<x-lareon::admin-editor-layout type="update"  :instance="$vacancy">
    @section('title', __('edit the :title',['title'=>__('vacancy') . " ($vacancy->title)"]))
    @section('description', __('in this window you can edit the :title' ,['title'=>__('vacancy') . " ($vacancy->title)"]))

    @section('formRoute', route('admin.employments.vacancies.update', $vacancy))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.employments.vacancies.index')" :title="__('all :title',['title'=>__('vacancies')])" color="index"/>
        <x-lareon::link.btn-outline :href="route('admin.employments.vacancies.create')" :title="__('new :title',['title'=>__('vacancy')])" color="create" can="admin.vacancy.create"/>
    @endsection
    @section('header.end')
        @parent
            <x-lareon::link.delete :href="route('admin.employments.vacancies.destroy', $vacancy)" can="admin.vacancy.delete"/>
    @endsection
    @section('form')
        <x-lareon::sections.title :value="old('title') ?? $vacancy->title" name="title" :placeholder="__('enter a unique :title',['title'=>__('title')])" :required="true"/>
        <x-lareon::sections.editor :title="__('body')" name="body" :placeholder="__('write a :title' ,['title'=>__('body')])" :required="false" rows="30" :open="true">{{old('body') ?? $vacancy->body}}</x-lareon::sections.editor>
        <x-lareon::dynamic.single :title="__('requirements')" name="requirements" :value="old('requirements' ,$vacancy->requirements ?? [])" :required="false" :accordion="true"  :open="false" />
        <x-lareon::dynamic.single :title="__('advantages')" name="advantages" :value="old('advantages' ,$vacancy->advantages ?? [])" :required="false" :accordion="true"  :open="false" />
        <x-seo::sections.instance-editor :instance="$vacancy" :value="old('seo') ?? $vacancy->getSeo()" :sitemap="false"/>


    @endsection
    @section('aside')
        <x-lareon::sections.image value="{{old('featured_image') ?? $vacancy->featured_image}}" :title="__('featured image')" name="featured_image" />
        <x-tag::sections.tag :value=" old('tags') ?? $vacancy->tags->pluck('title')->toArray()"/>
        <x-employment::sections.vacancy-status :value="old('status'  , $vacancy->status->value ?? 1)" />

    @endsection
</x-lareon::admin-editor-layout>
