<x-main::admin-editor-layout :instance="$demand" method="PATCH">
    @section('title',__('edit :title',['title'=>__('demand')]))
    @section('header-description',__('in this window you can see and edit the :title (:item)',['title'=>__('demand'),'item'=>$demand->name]))
    @section('formRoute',route('admin.occupations.demands.update', $demand))
    @section('hero-start-section')
        <x-main::link.header :href="route('admin.occupations.demands.index')" :title="__('all :title',['title'=>__('demand')])" />
        @can('job-demand-create')
            <x-main::link.header :href="route('admin.occupations.demands.create')" :title="__('new :title',['title'=>__('demand')])" />
        @endcan
    @endsection
    @section('hero-end-section')
        @can('job-demand-delete')
            <x-main::link.delete :route="route('admin.occupations.demands.destroy' , $demand)" title="{{$demand->name}}"/>
        @endcan
    @endsection
    @section('main')
        <x-main::table class="bg">
            <tr>
                <th class="p-3 font-bold">{{__('name')}}</th>
                <td class="p-3">{{$demand->name}}</td>
            </tr>
            <tr>
                <th class="p-3 font-bold">{{__('phone')}}</th>
                <td class="p-3">{{$demand->phone}}</td>
            </tr>
            <tr>
                <th class="p-3 font-bold">{{__('email')}}</th>
                <td class="p-3">{{$demand->email}}</td>
            </tr>
            <tr>
                <th class="p-3 font-bold">{{__('job title')}}</th>
                <td class="p-3">{{$demand->job_title}}</td>
            </tr>
            <tr>
                <th class="p-3 font-bold">{{__('created at')}}</th>
                <td class="p-3">{{$demand->created_at}}</td>
            </tr>
            <tr>
                <th class="p-3 font-bold">{{__('ip')}}</th>
                <td class="p-3">{{$demand->ip_address}}</td>
            </tr>
            <tr>
                <th class="p-3 font-bold">{{__('result')}}</th>
                <td class="p-3">
                  <span
                      class="font-bold {{$demand->result == 'rejected' ? 'text-red-600' : ($demand->result == 'accepted' ?  'text-green-600' : 'text-yellow-600')}}">
                            {{__($demand->result)}}
                   </span>
                </td>
            </tr>
        </x-main::table>
        @include('employment::layouts.admin.sections.pdf-reader' ,['title'=>__('advantages') ,'open'=>'true','instance'=>$demand])

    @endsection
    @section('aside')
        @include('main::layouts.admin.sections.text' ,['open'=>'true' , 'name'=>'note','column'=>'note','title'=>'note','instance'=>$demand ])
        @include('employment::layouts.admin.sections.result' ,['open'=>'true','instance'=>$demand])

    @endsection

</x-main::admin-editor-layout>
