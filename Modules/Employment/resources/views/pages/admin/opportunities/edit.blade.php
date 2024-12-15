<x-main::admin-editor-layout :instance="$opportunity" method="PATCH">
    @section('title',__('edit :title',['title'=>__('opportunity')]))
    @section('header-description',__('in this window you can see and edit the :title (:item)',['title'=>__('opportunity'),'item'=>$opportunity->title]))
    @section('formRoute',route('admin.occupations.opportunities.update', $opportunity))
    @section('hero-start-section')
        <x-main::link.header :href="route('admin.occupations.opportunities.index')" :title="__('all :title',['title'=>__('opportunities')])" />
        @can('opportunity-create')
            <x-main::link.header :href="route('admin.occupations.opportunities.create')" :title="__('new :title',['title'=>__('opportunity')])" />
        @endcan
    @endsection
    @section('hero-end-section')
        @can('opportunity-delete')
            <x-main::link.delete :route="route('admin.occupations.opportunities.destroy' , $opportunity)" title="{{$opportunity->title}}"/>
        @endcan
    @endsection
    @section('top')
        @include('main::layouts.admin.sections.title',['instance'=>$opportunity])
    @endsection
    @section('main')
        @include('main::layouts.admin.sections.text-editor',['name'=>'body' ,'column'=>'body' ,'title'=>__('body'),'instance'=>$opportunity])
        <div class="flex flex-col gap-6">
            @include('employment::layouts.admin.sections.requirements' ,['title'=>__('requirements') ,'open'=>'false','instance'=>$opportunity])
            @include('employment::layouts.admin.sections.advantages' ,['title'=>__('advantages') ,'open'=>'false','instance'=>$opportunity])
        </div>
    @endsection
    @section('aside')
        @include('main::layouts.admin.sections.image',['open'=>'true', 'name'=>'featured_image', 'title'=>'featured_image', 'column'=>'featured_image','instance'=>$opportunity])
        @include('main::layouts.admin.sections.order',['open'=>'true', 'instance'=>$opportunity])
        @include('main::layouts.admin.sections.publish-status',['open'=>'false','date'=>false,'instance'=>$opportunity ])
    @endsection

</x-main::admin-editor-layout>
