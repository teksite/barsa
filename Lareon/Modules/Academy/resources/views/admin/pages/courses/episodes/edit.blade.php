<x-lareon::admin-editor-layout type="update"  :instance="$episode">
    @section('title', __('edit the :title',['title'=>__('episode') . " ($episode->title)"]))
    @section('description', __('in this window you can edit the :title' ,['title'=>__('episode') . " ($course->title)"]))

    @section('formRoute', route('admin.academy.courses.episodes.update', [$course ,$episode]))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.academy.courses.episodes.index',$course)"
                                    :title="__('all :title',['title'=>__('episodes')])" color="index"/>
        <x-lareon::link.btn-outline :href="route('admin.academy.courses.episodes.create' , $course)"
                                    :title="__('new :title',['title'=>__('episode')])" color="create"
                                    can="admin.course.create"/>
    @endsection
    @section('header.end')
        @parent
        <x-lareon::link.delete :href="route('admin.academy.courses.episodes.destroy', [$course , $episode])"
                               can="admin.course.delete"/>
    @endsection
    @section('form')
        <x-lareon::sections.title :value="old('title') ?? $episode->title" name="title"
                                  :placeholder="__('enter a unique :title',['title'=>__('title')])" :required="true"/>
        <x-lareon::sections.slug :link="$episode->path()" :value="old('slug') ?? $episode->slug" name="slug"
                                 :placeholder="__('enter a unique :title',['title'=>__('slug')])" :required="true"/>

        <x-lareon::sections.textarea :title="__('excerpt')" name="excerpt"
                                     :placeholder="__('write a :title' ,['title'=>__('excerpt')])" :required="false"
                                     :open="false">{{old('excerpt') ?? $episode->excerpt}}</x-lareon::sections.textarea>
        <x-lareon::sections.editor :title="__('body')" name="body"
                                   :placeholder="__('write a :title' ,['title'=>__('body')])" :required="false"
                                   rows="30" :open="true">{{old('body') ?? $episode->body}}</x-lareon::sections.editor>

        <x-academy::sections.course-chapter :value="old('chapter_id' ,$episode->chapter_id)"
                                            :items="$course->chapters->pluck('title' ,'id')"/>
        <div class="grid gap-6 md:grid-cols-2">
            <x-academy::sections.type :value="old('type',$episode->type->value ?? 1)"/>
            <x-academy::sections.order :value="old('order',$episode->order ?? 1)"/>
        </div>

        <x-academy::sections.video-file :mp4="old('mp4' ,$episode->mp4 ?? null)"
                                        :m3u8="old('m3u8' ,$episode->m3u8 ?? null)"
                                        :file="old('file' ,$episode->file ?? null)"/>

        <div class="grid gap-6 md:grid-cols-2">
            <x-lareon::sections.select-ajax :accordion="false"
                                            name="related_courses[]"
                                            title="related courses"
                                            :required="false"
                                            :multiple="true"
                                            :model="\Lareon\Modules\Academy\App\Models\Course::class"
                                            dataValue="id"
                                            dataLabel="title"
                                            dataSearch="title"
                                            :url="route('admin.ajax.academy.courses.get')"
                                            :selected="old('related_courses',$episode->relatedCourses->pluck('id')->toArray() ?? [])"
            />

            <x-lareon::sections.select-ajax :accordion="false"
                                            name="related_episodes[]"
                                            title="related episodes"
                                            :required="false"
                                            :multiple="true"
                                            :model="\Lareon\Modules\Academy\App\Models\Episode::class"
                                            dataValue="id"
                                            dataLabel="title"
                                            dataSearch="title"
                                            :url="route('admin.ajax.academy.episodes.get')"
                                            :selected="old('related_episodes',$episode->relatedEpisodes->pluck('id')->toArray() ?? [])"
            />
        </div>


        <x-seo::sections.instance-editor :instance="$episode" :value="old('seo') ?? $episode->getSeo()"/>

    @endsection
    @section('aside')
        <x-lareon::sections.image :value="old('featured_image' ,$episode->featured_image)" :title="__('featured image')"
                                  name="featured_image"/>
        <x-tag::sections.tag :value=" old('tags') ?? $episode->tags->pluck('title')->toArray()"/>

        <x-lareon::sections.publish-status name="publish_status"
                                           :value="[$episode->publish_status , $episode->published_at]"/>
    @endsection
</x-lareon::admin-editor-layout>
