<x-lareon::admin-editor-layout type="update"  :instance="$course">
    @section('title', __('edit the :title',['title'=>__('course') . " ($course->title)"]))
    @section('description', __('in this window you can edit the :title' ,['title'=>__('course') . " ($course->title)"]))

    @section('formRoute', route('admin.academy.courses.update', $course))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.academy.courses.index')" :title="__('all :title',['title'=>__('courses')])" color="index"/>
        <x-lareon::link.btn-outline :href="route('admin.academy.courses.episodes.index',$course)" :title="__('all :title',['title'=>__('episodes')])" color="index"/>
        <x-lareon::link.btn-outline :href="route('admin.academy.courses.create')" :title="__('new :title',['title'=>__('courses')])" color="create" can="admin.course.create"/>
    @endsection
    @section('header.end')
        @parent
            <x-lareon::link.delete :href="route('admin.academy.courses.destroy', $course)" can="admin.course.delete"/>
    @endsection
    @section('form')
        <x-lareon::sections.title :value="old('title') ?? $course->title" name="title" :placeholder="__('enter a unique :title',['title'=>__('title')])" :required="true"/>
        <x-lareon::sections.slug :link="$course->path()" :value="old('slug') ?? $course->slug" name="slug" :placeholder="__('enter a unique :title',['title'=>__('slug')])" :required="true"/>

        <x-lareon::sections.textarea :title="__('excerpt')" name="excerpt" :placeholder="__('write a :title' ,['title'=>__('excerpt')])" :required="false" :open="false">{{old('excerpt') ?? $course->excerpt}}</x-lareon::sections.textarea>
        <x-lareon::sections.editor :title="__('body')" name="body" :placeholder="__('write a :title' ,['title'=>__('body')])" :required="false" rows="30" :open="true">{{old('body') ?? $course->body}}</x-lareon::sections.editor>
        <div class="grid gap-6 md:grid-cols-2">
            <x-academy::sections.group :value="old('group_id',$course->group_id)"/>
            <x-academy::sections.type :value="old('type',$course->type->value)"/>
            <x-academy::sections.order :value="old('order',$course->order)"/>
            <x-academy::sections.mentor :value="old('mentor',$course->mentor ??'برسا نوین رای')"/>
        </div>
        <x-lareon::box>
            <x-academy::sections.chapter :title="__('chapters')" :value="old('chapters' ,$course->chapters?->pluck('title' ,'id')->toArray() ?? [])" :required="false" :accordion="true"  :open="true" />
        </x-lareon::box>

{{--        <x-seo::sections.instance-editor :instance="$course" :value="old('seo') ?? $course->getSeo()"/>--}}


    @endsection
    @section('aside')
        <x-lareon::sections.image :value="old('featured_image' ,$course->featured_image)" :title="__('featured image')" name="featured_image" />
        <x-lareon::sections.video :value="old('video' ,$course->video)" :title="__('video')" name="video" />
        <x-academy::sections.complete :value="old('is_completed' ,$course->is_completed)"/>
        <x-tag::sections.tag :value=" old('tags') ?? $course->tags->pluck('title')->toArray() ?? ['فضل 1']"/>
        <x-lareon::sections.publish-status name="publish_status" :value="[$course->publish_status , $course->published_at]"/>
    @endsection
</x-lareon::admin-editor-layout>
