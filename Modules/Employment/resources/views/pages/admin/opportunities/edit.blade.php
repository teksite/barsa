<x-main::admin-editor-layout :instance="$opportunity" method="PATCH">
    @section('title' , __('edit :title',['title'=>__('opportunity')]))))
    @section('header-description' , __("in this window you can edit the :title (:item)", ['title'=>__('opportunity') , 'item'=>$opportunity->title]))

    @section('formRoute',route('admin.occupations.opportunities.update', $opportunity))

    @section('hero-start-section')
        <x-main::link-header :title="__(':title list',['title'=>__('opportunities')])" :href="route('admin.occupations.opportunities.index')"/>

    @can('job-opportunity-create')
         <x-main::link-header :title="__('new :title',['title'=>__('opportunity')])" :href="route('admin.occupations.opportunities.create')"/>
    @endcan

    @endsection
    @section('hero-end-section')
        @can('opportunity-delete')
            <x-main::link-delete :route="route('admin.occupations.opportunities.destroy' , $opportunity)" title="{{$opportunity->name}}"/>
        @endcan
    @endsection

    @section('main')
         @include('main::layouts.admin.sections.title',['instance'=>$opportunity])
         @include('main::layouts.admin.sections.text-editor',['instance'=>$opportunity])
        <div class="flex flex-col gap-6">
            @include('employment::layouts.admin.sections.requirements' ,['title'=>__('requirements') ,'open'=>'false','instance'=>$opportunity])
            @include('employment::layouts.admin.sections.advantages' ,['title'=>__('advantages') ,'open'=>'false','instance'=>$opportunity])
        </div>
    @endsection

    @section('aside')
        @include('main::layouts.admin.sections.image' ,['open'=>'true' , 'column'=>'featured_image','title'=>'featured image','instance'=>$opportunity])

        @include('main::layouts.admin.sections.publish-status' ,['title'=>__('status'),'open'=>true,'instance'=>$opportunity])
    @endsection


    @section('aside')

    @endsection

</x-main::admin-editor-layout>
