<x-lareon::admin-editor-layout type="update"  :instance="$software">
    @section('title', __('edit the :title',['title'=>__('software') . " ($software->title)"]))
    @section('description', __('in this window you can edit the :title' ,['title'=>__('software') . " ($solution->title)"]))

    @section('formRoute', route('admin.system.solutions.software.update', [$solution,$software]))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.system.solutions.software.index', $solution)" :title="__('all :title',['title'=>__('software')])" color="index"/>
        <x-lareon::link.btn-outline :href="route('admin.system.solutions.software.create', $solution)" :title="__('new :title',['title'=>__('software')])" color="create" can="admin.software.create"/>
    @endsection
    @section('header.end')
        @parent
            <x-lareon::link.delete :href="route('admin.system.solutions.software.destroy', [$solution,$software])" can="admin.software.delete"/>
    @endsection
    @section('form')
        <x-lareon::sections.title :value="old('title' , $software->title)" name="title" :placeholder="__('enter a unique :title',['title'=>__('title')])" :required="true"/>
        <x-lareon::sections.slug :link="$software->path()" :value="old('slug', $software->slug)" name="slug" :placeholder="__('enter a unique :title',['title'=>__('slug')])" :required="true"/>
        <x-lareon::box>
            <x-lareon::sections.text :value="old('motto' ,$software->motto ?? '')" :title="__('motto')" name="motto" :placeholder="__('write a :title',['title'=>__('motto')])" :required="false"/>
        </x-lareon::box>
        <x-lareon::sections.textarea :title="__('excerpt')" name="excerpt" :placeholder="__('write a :title' ,['title'=>__('excerpt')])" :required="false" :open="false">{{old('excerpt' , $software->excerpt ?? '')}}</x-lareon::sections.textarea>
        <x-lareon::sections.editor :title="__('introduction')" name="introduction" :placeholder="__('write a :title' ,['title'=>__('introduction')])" :required="false" rows="30" :open="true">{{old('introduction' , $software->introduction ?? '')}}</x-lareon::sections.editor>
        <x-lareon::sections.editor :title="__('body')" name="body" :placeholder="__('write a :title' ,['title'=>__('body')])" :required="false" rows="30" :open="true">{{old('body' , $software->body ?? '')}}</x-lareon::sections.editor>

        <x-lareon::static.media :value="old('video' ,$software->video ?? [])" :title="__('video')" name="video" :accordion="true"/>

        <div class="space-y-6">
            <x-lareon::dynamic.content-content :title="__('advantages')" name="advantages" :value="old('advantages'  , $software->advantages ?? [])" :required="false" :accordion="true"  :open="false" />
            <x-lareon::dynamic.single-content :title="__('properties')" name="properties" :value="old('properties'  , $software->properties ?? [])" :required="false" :accordion="true"  :open="false" />
            <x-lareon::dynamic.single-content :title="__('benefits')" name="benefits" :value="old('benefits'  , $software->benefits ?? [])" :required="false" :accordion="true"  :open="false" />
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <div>
                <x-catalog::sections.catalogs :value="old('catalog_id', $software->catalog_id ?? null)" :title="__('catalog')" name="catalog_id" />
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
                                                :selected="old('annotation_id', $software->annotation_id ?? null)"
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
                                                :selected="old('category_id', $software->category_id ?? null)"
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
                                            :selected="old('customers' , $software->customers->pluck('id')->toArray() ?? [])"
            />
        </div>

        <x-lareon::sections.faq :value="old('faq' ,$software->faq ?? [])" :open="false" />
        <x-seo::sections.instance-editor :instance="$software" :value="old('seo') ?? $software->getSeo()"/>
    @endsection
    @section('aside')
        <x-lareon::sections.image :value="old('featured_image' ,$software->featured_image ?? '')" :title="__('featured image')" name="featured_image" size="600*400"/>
        <x-lareon::sections.image :value="old('banner',$software->banner ?? '')" :title="__('featured image')" name="banner" size="1920*700"/>
        <x-lareon::sections.image :value="old('icon' ,$software->icon ?? '')" :title="__('icon')" name="icon" size="400*400"/>
        <x-system::sections.software-group :value="old('group_id' ,$software->group_id)" :items="$solution->groups?->pluck('title' ,'id')->toArray()"/>

        <x-lareon::sections.template :value="old('template' ,$software->template ?? '')" :accordion="true" path="pages/system/software/templates"/>

        <x-tag::sections.tag :value=" old('tags') ?? $software->tags->pluck('title')->toArray()"/>
        <x-lareon::sections.publish-status name="publish_status" :value="[$software->publish_status , $software->published_at]"/>
    @endsection
</x-lareon::admin-editor-layout>
