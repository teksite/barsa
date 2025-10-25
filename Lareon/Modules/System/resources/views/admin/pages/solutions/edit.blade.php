<x-lareon::admin-editor-layout type="update"  :instance="$solution">
    @section('title', __('edit the :title',['title'=>__('solution') . " ($solution->title)"]))
    @section('description', __('in this window you can edit the :title' ,['title'=>__('solution') . " ($solution->title)"]))

    @section('formRoute', route('admin.system.solutions.update', $solution))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.system.solutions.index')" :title="__('all :title',['title'=>__('solutions')])" color="index"/>
        <x-lareon::link.btn-outline :href="route('admin.system.solutions.create')" :title="__('new :title',['title'=>__('solution')])" color="create" can="admin.software.create"/>
    @endsection
    @section('header.end')
        @parent
            <x-lareon::link.delete :href="route('admin.system.solutions.destroy', $solution)" can="admin.software.delete"/>
    @endsection
    @section('form')
        <x-lareon::sections.title :value="old('title' , $solution->title)" name="title" :placeholder="__('enter a unique :title',['title'=>__('title')])" :required="true"/>
        <x-lareon::sections.slug :link="$solution->path()" :value="old('slug', $solution->slug)" name="slug" :placeholder="__('enter a unique :title',['title'=>__('slug')])" :required="true"/>

        <x-lareon::box>
            <x-lareon::sections.text :value="old('motto' ,$solution->motto ?? '')" :title="__('motto')" name="motto" :placeholder="__('write a :title',['title'=>__('motto')])" :required="false"/>
        </x-lareon::box>
        <x-lareon::sections.textarea :title="__('excerpt')" name="excerpt" :placeholder="__('write a :title' ,['title'=>__('excerpt')])" :required="false" :open="false">{{old('excerpt' , $solution->excerpt ?? '')}}</x-lareon::sections.textarea>
        <x-lareon::sections.editor :title="__('introduction')" name="introduction" :placeholder="__('write a :title' ,['title'=>__('introduction')])" :required="false" rows="30" :open="true">{{old('introduction' , $solution->introduction ?? '')}}</x-lareon::sections.editor>
        <x-lareon::sections.editor :title="__('body')" name="body" :placeholder="__('write a :title' ,['title'=>__('body')])" :required="false" rows="30" :open="true">{{old('body' , $solution->body ?? '')}}</x-lareon::sections.editor>

        <div class="space-y-6">
            <x-lareon::dynamic.content-content :title="__('advantages')" name="advantages" :value="old('advantages'  , $solution->advantages ?? [])" :required="false" :accordion="true"  :open="false" />
            <x-lareon::dynamic.single-content :title="__('properties')" name="properties" :value="old('properties'  , $solution->properties ?? [])" :required="false" :accordion="true"  :open="false" />
            <x-lareon::dynamic.single-content :title="__('benefits')" name="benefits" :value="old('benefits'  , $solution->benefits ?? [])" :required="false" :accordion="true"  :open="false" />
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <div>
                <x-catalog::sections.catalogs :value="old('catalog_id', $solution->catalog_id ?? null)" :title="__('catalog')" name="catalog_id" />
            </div>
            <div>
                <x-lareon::sections.select-ajax :accordion="true"
                                                name="annotation_id"
                                                title="annotation"
                                                :required="false"
                                                :multiple="false"
                                                :model="\Lareon\Modules\Blog\App\Models\Annotation::class"
                                                dataValue="id"
                                                dataLabel="title"
                                                dataSearch="title"
                                                :url="route('admin.ajax.blog.annotations.get')"
                                                :selected="old('annotation_id', $solution->annotation_id ?? null)"
                />
            </div>
            <div>
                <x-lareon::sections.select-ajax :accordion="true"
                                                name="category_id"
                                                title="category"
                                                :required="false"
                                                :multiple="false"
                                                :model="\Lareon\Modules\Blog\App\Models\Category::class"
                                                dataValue="id"
                                                dataLabel="title"
                                                dataSearch="title"
                                                :url="route('admin.ajax.blog.categories.get')"
                                                :selected="old('category_id', $solution->category_id ?? null)"
                />
            </div>
        </div>

        <div>
            <x-lareon::sections.select-ajax :accordion="true"
                                            name="customers[]"
                                            title="customers"
                                            :required="false"
                                            :multiple="true"
                                            :model="\Lareon\Modules\Customer\App\Models\Customer::class"
                                            dataValue="id"
                                            dataLabel="title"
                                            dataSearch="title"
                                            :url="route('admin.ajax.customers.get')"
                                            :selected="old('customers' , $solution->customers->pluck('id')->toArray() ?? [])"
            />
        </div>

        <x-lareon::sections.faq :value="old('faq' ,$solution->faq ?? [])" :open="false" />

        <x-seo::sections.instance-editor :instance="$solution" :value="old('seo') ?? $solution->getSeo()"/>
    @endsection
    @section('aside')
        <x-lareon::sections.image :value="old('featured_image' ,$solution->featured_image ?? '')" :title="__('featured image')" name="featured_image" size="600*400"/>
        <x-lareon::sections.image :value="old('icon' ,$solution->icon ?? '')" :title="__('icon')" name="icon" size="400*400"/>
        <x-lareon::sections.gallery :value="old('gallery' ,$solution->gallery ?? [])" :title="__('gallery')" name="gallery[]" />
        <x-lareon::sections.video :value="old('video' ,$solution->video ?? '')" :title="__('video')" name="video" />
        <x-lareon::sections.template :value="old('template' ,$solution->template ?? '')" :accordion="true" path="pages/system/solutions/templates"/>

        <x-tag::sections.tag :value=" old('tags') ?? $solution->tags->pluck('title')->toArray()"/>
        <x-lareon::sections.publish-status name="publish_status" :value="[$solution->publish_status , $solution->published_at]"/>
    @endsection
</x-lareon::admin-editor-layout>
