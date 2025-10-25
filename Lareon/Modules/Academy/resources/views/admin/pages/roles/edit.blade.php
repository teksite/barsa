<x-lareon::admin-editor-layout type="update"  :instance="$role">
    @section('title', __('edit the :title',['title'=>__('role') . " ($role->title)"]))
    @section('description', __("in this section, you can manage roles access to courses"))

    @section('formRoute', route('admin.academy.roles.update', $role))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.academy.roles.index')" :title="__('all :title',['title'=>__('roles')])" color="index"/>
    @endsection

    @section('form')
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
                                        :selected="old('related_courses',$role->courses->pluck('id')->toArray() ?? [])"
        />

        <x-lareon::sections.select-ajax :accordion="false"
                                        name="related_groups[]"
                                        title="related groups"
                                        :required="false"
                                        :multiple="true"
                                        :model="\Lareon\Modules\Academy\App\Models\CourseGroup::class"
                                        dataValue="id"
                                        dataLabel="title"
                                        dataSearch="title"
                                        :url="route('admin.ajax.academy.group.get')"
                                        :selected="old('related_groups',$role->courseGroups->pluck('id')->toArray() ?? [])"
        />


    @endsection
</x-lareon::admin-editor-layout>
