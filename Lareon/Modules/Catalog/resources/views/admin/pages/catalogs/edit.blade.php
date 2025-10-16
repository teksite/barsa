<x-lareon::admin-editor-layout type="update"  :instance="$catalog">
    @section('title', __('edit the :title',['title'=>__('catalog') . " ($catalog->title)"]))
    @section('description', __('in this window you can edit the :title' ,['title'=>__('catalog') . " ($catalog->title)"]))

    @section('formRoute', route('admin.catalogs.update', $catalog))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.catalogs.index')" :title="__('all :title',['title'=>__('catalogs')])" color="index"/>
        <x-lareon::link.btn-outline :href="route('admin.catalogs.create')" :title="__('new :title',['title'=>__('catalogs')])" color="create" can="admin.catalog.create"/>
    @endsection
    @section('header.end')
        @parent
            <x-lareon::link.delete :href="route('admin.catalogs.destroy', $catalog)" can="admin.catalog.delete"/>
    @endsection
    @section('form')
        <x-lareon::sections.title :value="old('title') ?? $catalog->title" name="title" :placeholder="__('enter a unique :title',['title'=>__('title')])" :required="true"/>

        <x-lareon::sections.textarea :title="__('excerpt')" name="excerpt" :placeholder="__('write a :title' ,['title'=>__('excerpt')])" :required="false"  :accordion="false">{{old('excerpt') ?? $catalog->excerpt}}</x-lareon::sections.textarea>
        <x-lareon::box>
            <x-lareon::sections.text dir="ltr" :value="old('file' ,$catalog->file)" :title="__('file')" name="file" />
              @if($catalog->file)
                 <div class="flex">
                     {{__('visit the catalog')}}
                         <x-lareon::link.show :href="$catalog->path()"/>
                 </div>
              @endif
        </x-lareon::box>

    @endsection
    @section('aside')
        <x-lareon::sections.image value="{{old('featured_image') ?? $catalog->featured_image}}" :title="__('featured image')" name="featured_image" />

    @endsection
</x-lareon::admin-editor-layout>
