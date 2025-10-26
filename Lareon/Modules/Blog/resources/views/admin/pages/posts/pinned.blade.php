<x-lareon::admin-entry-layout type="update">
    @push('headerScripts')
        @vite(['Lareon/Modules/Blog/resources/js/app.js','Lareon/Modules/Blog/resources/css/app.css'])
    @endpush
    @section('title', __('pinned posts'))
    @section('description', __('highlight your pinned and important posts to keep your audience updated on key content'))
    @section('form')
        <div>
            <x-lareon::sections.select-ajax :accordion="false"
                                            name="post_id"
                                            title="post"
                                            :required="false"
                                            :multiple="false"
                                            :model="\Lareon\Modules\Blog\App\Models\Post::class"
                                            dataValue="id"
                                            dataLabel="title"
                                            dataSearch="title"
                                            :url="route('admin.ajax.blog.posts.get')"
                                            :selected="old(null)"
            />
        </div>


    @endsection
    @section('list')
        <form action="{{route('admin.blog.pinned.update')}}" method="POST">
            @csrf
            @method('PATCH')
            <fieldset class="fieldset">
                <legend class="legend">
                    {{__('items')}}
                </legend>
                @csrf
                <x-blog::sections.pinned-items :items="$posts"/>
                <div class="mt-6 flex items-center justify-end">
                    <x-lareon::button.solid color="update">
                        {{__('update')}}
                    </x-lareon::button.solid>
                </div>
            </fieldset>
        </form>
    @endsection

</x-lareon::admin-entry-layout>
