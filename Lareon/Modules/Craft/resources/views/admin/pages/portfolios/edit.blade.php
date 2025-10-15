<x-lareon::admin-editor-layout type="update"  :instance="$portfolio">
@section('title', __('edit the :title',['title'=>__('page') . " ($portfolio->title)"]))
    @section('description', __('in this window you can edit the :title' ,['title'=>__('page') . " ($portfolio->title)"]))

    @section('formRoute', route('admin.craft.groups.portfolios.update', [$group,$portfolio]))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.craft.groups.portfolios.index' ,$group)" :title="__('all :title',['title'=>__('portfolio')])" color="index"/>
        <x-lareon::link.btn-outline :href="route('admin.craft.groups.portfolios.create',$group)" :title="__('new :title',['title'=>__('portfolio')])" color="create" can="admin.portfolio.create"/>
    @endsection
    @section('header.end')
        @parent
            <x-lareon::link.delete :href="route('admin.craft.groups.portfolios.destroy', [$group,$portfolio])" can="admin.portfolio.delete"/>
    @endsection
    @section('form')
        <x-lareon::sections.title :value="old('title') ?? $portfolio->title" name="title" :placeholder="__('enter a unique :title',['title'=>__('title')])" :required="true"/>
        <x-lareon::sections.slug :link="$portfolio->path()" :value="old('slug') ?? $portfolio->slug" name="slug" :placeholder="__('enter a unique :title',['title'=>__('slug')])" :required="true"/>

        <x-lareon::sections.editor :title="__('body')" name="body" :placeholder="__('write a :title' ,['title'=>__('body')])" :required="false" rows="30" :open="true">{{old('body', $portfolio->body)}}</x-lareon::sections.editor>

        <x-lareon::sections.text :title="__('url')" :value="old('url' , $portfolio->url)" name="url" :placeholder="__('enter a :title',['title'=>__('url')])" :accordion="true" :required="false"/>
        <div class="grid gap-6 md:grid-cols-2">
            <x-lareon::sections.image :value="old('first_image' , $portfolio->first_image)" :title="__('desktop image')" name="first_image" />
            <x-lareon::sections.image :value="old('second_image' , $portfolio->second_image)" :title="__('mobile image')" name="second_image" />
            <x-lareon::sections.gallery :value="old('gallery' , $portfolio->gallery)" :title="__('gallery')" name="gallery" />
            <x-lareon::sections.video :value="old('video' , $portfolio->video)" :title="__('video')" name="video" />
        </div>
        <x-seo::sections.instance-editor :instance="$portfolio" :value="old('seo') ?? $portfolio->getSeo()"/>


    @endsection
    @section('aside')
        <x-lareon::sections.image :value="old('featured_image',$portfolio->featured_image)" :title="__('featured image')" name="featured_image" />
        <x-craft::sections.type :value="old('type' , $portfolio->type)"/>
        <x-lareon::sections.users :value="old('users_id' , $portfolio->user_id)" :title="__('author')" title="author" name="user_id"/>

        <x-tag::sections.tag :value=" old('tags', $portfolio->tags->pluck('title')->toArray())"/>
    @endsection
</x-lareon::admin-editor-layout>
