<x-main::admin-editor-layout :instance="$document" method="PATCH">
    @section('title',__('edit :title',['title'=>__('post')]))
    @section('header-description',__('in this window you can see and edit the :title (:item)',['title'=>__('post'),'item'=>$document->title]))
    @section('formRoute',route('admin.documentaries.documents.update', $document))
    @section('hero-start-section')
        <x-main::link.header :href="route('admin.documentaries.documents.index')" :title="__('all :title',['title'=>__('documents')])" />
        @can('post-create')
            <x-main::link.header :href="route('admin.documentaries.documents.create')" :title="__('new :title',['title'=>__('post')])" />
        @endcan
    @endsection
    @section('hero-end-section')
        @can('post-delete')
            <x-main::link.delete :route="route('admin.documentaries.documents.destroy' , $document)" title="{{$document->title}}"/>
        @endcan
    @endsection
    @section('top')
        @include('main::layouts.admin.sections.title',['instance'=>$document])
        @include('main::layouts.admin.sections.slug',['instance'=>$document])
    @endsection
    @section('main')
        @include('documentary::layouts.admin.sections.link',['open'=>'true','instance'=>$document])
        @include('main::layouts.admin.sections.text-editor',['name'=>'body' ,'column'=>'body' ,'title'=>__('body'),'instance'=>$document])
        @include('main::layouts.admin.sections.seo',['instance'=>$document])
    @endsection
    @section('aside')
        @include('main::layouts.admin.sections.image',['open'=>'true', 'name'=>'featured_image', 'title'=>'featured_image', 'column'=>'featured_image','instance'=>$document])
        @include('documentary::layouts.admin.sections.categories',['open'=>'true','instance'=>$document])
        @include('main::layouts.admin.sections.order',['open'=>'true' ,'default'=>\Modules\Documentary\Models\Document::query()->max('order') ,'instance'=>$document])

        @include('main::layouts.admin.sections.tags',['open'=>'false','instance'=>$document])
    @endsection

</x-main::admin-editor-layout>
