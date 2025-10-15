<x-lareon::admin-editor-layout type="update"  :instance="$service">
    @section('title', __('edit the :title',['title'=>__('service') . " ($service->title)"]))
    @section('description', __('in this window you can edit the :title' ,['title'=>__('service') . " ($service->title)"]))

    @section('formRoute', route('admin.services.update', $service))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.services.index')" :title="__('all :title',['title'=>__('services')])" color="index"/>
        <x-lareon::link.btn-outline :href="route('admin.services.create')" :title="__('new :title',['title'=>__('services')])" color="create" can="admin.service.create"/>
    @endsection
    @section('header.end')
        @parent
            <x-lareon::link.delete :href="route('admin.services.destroy', $service)" can="admin.service.delete"/>
    @endsection
    @section('form')
        <x-lareon::sections.title :value="old('title' ,  $service->title)" name="title" :placeholder="__('enter a unique :title',['title'=>__('title')])" :required="true"/>
        <x-lareon::sections.slug :link="$service->path()" :value="old('slug' , $service->slug)" name="slug" :placeholder="__('enter a unique :title',['title'=>__('slug')])" :required="true"/>

        <x-lareon::sections.textarea :title="__('excerpt')" name="excerpt" :placeholder="__('write a :title' ,['title'=>__('excerpt')])" :required="false" :open="false">{{old('excerpt' , $service->excerpt)}}</x-lareon::sections.textarea>
        <x-lareon::sections.editor :title="__('introduction')" name="introduction" :placeholder="__('write a :title' ,['title'=>__('introduction')])" :required="true" rows="30" :open="true">{{old('introduction',$service->introduction)}}</x-lareon::sections.editor>
        <x-lareon::sections.editor :title="__('body')" name="body" :placeholder="__('write a :title' ,['title'=>__('body')])" :required="false" rows="30" :open="false">{{old('body',$service->body)}}</x-lareon::sections.editor>

        <x-lareon::dynamic.content :title="__('features')" name="features" :placeholder="__('write a :title' ,['title'=>__('feature')])" :value="old('features' , $service->features)" :open="false"/>
        <x-lareon::dynamic.content :title="__('callouts')" name="callouts" :placeholder="__('write a :title' ,['title'=>__('feature')])" :value="old('features' , $service->callouts)" :open="false"/>
        <x-team::sections.teams :value="old('team_id' , $service->team_id)"/>

        <x-seo::sections.instance-editor :instance="$service" :value="old('seo' ,$service->getSeo())"/>


    @endsection
    @section('aside')
        <x-lareon::sections.image value="{{old('featured_image') ?? $service->featured_image}}" :title="__('featured image')" name="featured_image" />
        <x-lareon::sections.image value="{{old('banner') ?? $service->banner}}" :title="__('banner')" name="banner" />
        <x-lareon::sections.template :value="old('template') ?? $service->template" :accordion="true" path="services/services/templates"/>
        <x-craft::sections.groups :value="old('group_id', $service->portfolioGroups->pluck('id')->toArray())"/>

        <x-tag::sections.tag :value=" old('tags') ?? $service->tags->pluck('title')->toArray()"/>
    @endsection
</x-lareon::admin-editor-layout>
