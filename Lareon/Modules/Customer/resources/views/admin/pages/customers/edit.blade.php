<x-lareon::admin-editor-layout type="update"  :instance="$customer">
    @section('title', __('edit the :title',['title'=>__('customer') . " ($customer->title)"]))
    @section('description', __('in this window you can edit the :title' ,['title'=>__('customer') . " ($customer->title)"]))

    @section('formRoute', route('admin.customers.update', $customer))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.customers.index')" :title="__('all :title',['title'=>__('customers')])" color="index"/>
        <x-lareon::link.btn-outline :href="route('admin.customers.create')" :title="__('new :title',['title'=>__('customers')])" color="create" can="admin.customer.create"/>
    @endsection
    @section('header.end')
        @parent
            <x-lareon::link.delete :href="route('admin.customers.destroy', $customer)" can="admin.customer.delete"/>
    @endsection
    @section('form')
        <x-lareon::sections.title :value="old('title') ?? $customer->title" name="title" :placeholder="__('enter a unique :title',['title'=>__('title')])" :required="true"/>
        <x-lareon::sections.slug :link="$customer->path()" :value="old('slug') ?? $customer->slug" name="slug" :placeholder="__('enter a unique :title',['title'=>__('slug')])" :required="true" />

        <x-lareon::sections.textarea :title="__('excerpt')" name="excerpt" :placeholder="__('write a :title' ,['title'=>__('excerpt')])" :required="false" :open="false">{{old('excerpt') ?? $customer->excerpt}}</x-lareon::sections.textarea>
        <x-lareon::sections.editor :title="__('body')" name="body" :placeholder="__('write a :title' ,['title'=>__('body')])" :required="false" rows="30" :open="true">{{old('body') ?? $customer->body}}</x-lareon::sections.editor>
        <x-lareon::sections.textarea :title="__('quote')" name="quote" :placeholder="__('write a :title' ,['title'=>__('quote')])" :required="false" :open="false">{{old('quote') ?? $customer->quote}}</x-lareon::sections.textarea>
        <x-customer::sections.active-status :value="old('active' , $customer->active ?? 0)" />
        <x-customer::sections.attribute :value="old('attributes' , $customer->attributeValueIds() ?? [] )" />

        <x-seo::sections.instance-editor :instance="$customer" :value="old('seo') ?? $customer->getSeo()"/>


    @endsection
    @section('aside')
        <x-lareon::sections.image value="{{old('featured_image') ?? $customer->featured_image}}" :title="__('featured image')" name="featured_image" />
        <x-lareon::sections.image value="{{old('icon') ?? $customer->icon}}" :title="__('icon')" name="icon" />
        <x-lareon::sections.video value="{{old('video') ?? $customer->video}}" :title="__('video')" name="video" />
        <x-tag::sections.tag :value=" old('tags') ?? $customer->tags->pluck('title')->toArray()"/>
    @endsection
</x-lareon::admin-editor-layout>
