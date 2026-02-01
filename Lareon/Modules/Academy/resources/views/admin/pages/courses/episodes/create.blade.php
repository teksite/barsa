<x-lareon::admin-editor-layout>
    @section('title', __('new :title',['title'=>__('episode')]))
    @section('description', __('in this window you can create a new :title',['title'=>__('episode')])  ." ($course->title)")
    @section('formRoute', route('admin.academy.courses.episodes.store',$course))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.academy.courses.episodes.index',$course)" :title="__('all :title',['title'=>__('episodes')])" color="index"/>
    @endsection
    @section('form')
        <x-lareon::sections.title :value="old('title')" name="title" :placeholder="__('enter a unique :title',['title'=>__('title')])" :required="true"/>
        <x-lareon::sections.slug :value="old('slug')" name="slug" :placeholder="__('enter a unique :title',['title'=>__('slug')])" :required="true"/>

        <x-lareon::sections.textarea :title="__('excerpt')" name="excerpt" :placeholder="__('write a :title' ,['title'=>__('excerpt')])" :required="false" :open="false">{{old('excerpt')}}</x-lareon::sections.textarea>
        <x-lareon::sections.editor :title="__('body')" name="body" :placeholder="__('write a :title' ,['title'=>__('body')])" :required="false" rows="30" :open="true">{{old('body')}}</x-lareon::sections.editor>

        <x-academy::sections.course-chapter :value="old('chapter_id')" :items="$course->chapters->pluck('title' ,'id')"/>
        <div class="grid gap-6 md:grid-cols-2">
            <x-academy::sections.type :value="old('type')"/>
            <x-academy::sections.order :value="old('order')"/>
        </div>

        <x-academy::sections.video-file :mp4="old('mp4')" :m3u8="old('m3u8')" :file="old('file')"/>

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
                                            :selected="old('related_courses', [])"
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
                                            :selected="old('related_episodes', [])"
            />
        </div>

        <x-seo::sections.instance-editor :value="old('seo')"/>
    @endsection
    @section('aside')
        <x-lareon::sections.image value="{{'/uploads/images/courses/process-maker/'?? old('featured_image')}}" :title="__('featured image')" name="featured_image" />
        <x-tag::sections.tag :value=" old('tags')"/>
        <x-lareon::sections.publish-status name="publish_status"/>
    @endsection

</x-lareon::admin-editor-layout>
