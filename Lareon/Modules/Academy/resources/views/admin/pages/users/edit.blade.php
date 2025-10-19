<x-lareon::admin-editor-layout type="update" :instance="$user">
    @section('title', __('edit the access of :title',['title'=>__('user'). " ($user->name)"]))
    @section('description', __('in this window you can edit the :title' ,['title'=>__('user') . " ($user->name)"]))

    @section('formRoute', route('admin.academy.users.update', $user))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.academy.users.index')" :title="__('all :title',['title'=>__('users')])" color="index"/>
    @endsection

    @section('form')
        <x-lareon::box class="grid xl:grid-cols-2 gap-6 mb-6">
            <x-lareon::sections.select-ajax :accordion="false"
                name="relative_courses[]"
                title="realative courses"
                :required="true"
                :multiple="true"
                :model="\Lareon\Modules\Academy\App\Models\Course::class"
                dataValue="id"
                dataLabel="title"
                dataSearch="title"
                :url="route('admin.ajax.academy.courses.get')"
                :selected="old('relative_courses',$user->courses->pluck('id')->toArray() ?? [])"
            />
        </x-lareon::box>
    @endsection
    @section('aside')
        <x-lareon::box class="text-xs">
            <div>
                <span>{{__('roles')}}:</span> <span
                    class="font-bold">{{$user->roles->pluck('title')->implode(', ')}}</span>
            </div>
        </x-lareon::box>
    @endsection
</x-lareon::admin-editor-layout>
