<x-lareon::admin-editor-layout>
    @section('title', __('new :title',['title'=>__('software')]) ." ($solution->title)")
    @section('description', __('in this window you can create a new :title',['title'=>__('software')]))
    @section('formRoute', route('admin.system.solutions.software.store',$solution))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.system.solutions.software.index',$solution)" :title="__('all :title',['title'=>__('software')])" color="index"/>
    @endsection
    @section('form')
        <x-lareon::sections.title :value="old('title')" name="title" :placeholder="__('enter a unique :title',['title'=>__('title')])" :required="true"/>
        <x-lareon::sections.slug :value="old('slug')" name="slug" :placeholder="__('enter a unique :title',['title'=>__('slug')])" :required="true"/>

    <x-lareon::box>
        <x-lareon::sections.text :value="old('motto')" :title="__('motto')" name="motto" :placeholder="__('write a :title',['title'=>__('motto')])" :required="false"/>
    </x-lareon::box>
        <x-lareon::sections.textarea :title="__('excerpt')" name="excerpt" :placeholder="__('write a :title' ,['title'=>__('excerpt')])" :required="false" :open="false">{{old('excerpt')}}</x-lareon::sections.textarea>
        <x-lareon::sections.editor :title="__('introduction')" name="introduction" :placeholder="__('write a :title' ,['title'=>__('introduction')])" :required="false" rows="30" :open="true">{{old('introduction')}}</x-lareon::sections.editor>
        <x-lareon::sections.editor :title="__('body')" name="body" :placeholder="__('write a :title' ,['title'=>__('body')])" :required="false" rows="30" :open="true">{{old('body')}}</x-lareon::sections.editor>

    <div class="space-y-6">
        <x-lareon::dynamic.content-content :title="__('advantages')" name="advantages" :value="old('advantages' ?? [])" :required="false" :accordion="true"  :open="false" />
        <x-lareon::dynamic.single-content :title="__('properties')" name="properties" :value="old('properties' ?? [])" :required="false" :accordion="true"  :open="false" />
        <x-lareon::dynamic.single-content :title="__('benefits')" name="benefits" :value="old('benefits' ?? [])" :required="false" :accordion="true"  :open="false" />
    </div>
    <div class="grid gap-6 lg:grid-cols-3">
        <div>
            <x-catalog::sections.catalogs :value="old('catalog_id')" :title="__('catalog')" name="catalog_id" />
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
                                                :selected="old('annotation_id')"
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
                                            :selected="old('category_id')"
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
                                            :selected="old('customers')"
            />
        </div>

    <x-lareon::sections.faq :value="old('faq')" :required="false" rows="30" :open="true" />

    <x-seo::sections.instance-editor :value="old('seo')"/>
    @endsection
    @section('aside')
        <x-lareon::sections.image :value="old('featured_image')" :title="__('featured image')" name="featured_image" size="600*400"/>
        <x-lareon::sections.image :value="old('banner')" :title="__('featured image')" name="banner" size="1920*700"/>
        <x-lareon::sections.image :value="old('icon')" :title="__('icon')" name="icon" size="400*400"/>
        <x-lareon::sections.video :value="old('video')" :title="__('video')" name="video" />
        <x-system::sections.software-group :value="old('group_id')" :items="$solution->groups?->pluck('title' ,'id')->toArray()"/>

        <x-lareon::sections.template :value="old('template')" :accordion="true" path="pages/system/software/templates"/>
        <x-tag::sections.tag :value="old('tags')"/>
        <x-lareon::sections.publish-status name="publish_status" />
    @endsection

</x-lareon::admin-editor-layout>
