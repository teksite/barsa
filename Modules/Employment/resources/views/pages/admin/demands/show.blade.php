<x-main::admin-editor-layout :instance="$jobRequest" method="PATCH">
    @section('title' , __('show :title',['title'=>__('job request')]))))
    @section('header-description' , __("in this window you can see details of :title (:item)", ['title'=>__('job opportunity') , 'item'=>$jobRequest->name]))

    @section('formRoute',route('admin.opportunities.jobRequests.update', $jobRequest))

    @section('hero-start-section')
        <a href="{{route('admin.opportunities.jobRequests.index')}}" class="regular">
            {{__('all')}}
        </a>
    @endsection
    @section('hero-end-section')
        @can('job-request-delete')
            <x-main::link-delete :route="route('admin.opportunities.jobRequests.destroy' , $jobRequest)"
                                 title="{{$jobRequest->name}}"/>
        @endcan
    @endsection

    @section('main')
        <x-main::table class="bg">
            <tr>
                <th class="p-3 font-bold">{{__('name')}}</th>
                <td class="p-3">{{$jobRequest->name}}</td>
            </tr>
            <tr>
                <th class="p-3 font-bold">{{__('phone')}}</th>
                <td class="p-3">{{$jobRequest->phone}}</td>
            </tr>
            <tr>
                <th class="p-3 font-bold">{{__('email')}}</th>
                <td class="p-3">{{$jobRequest->email}}</td>
            </tr>
            <tr>
                <th class="p-3 font-bold">{{__('job title')}}</th>
                <td class="p-3">{{$jobRequest->job_title}}</td>
            </tr>
            <tr>
                <th class="p-3 font-bold">{{__('created at')}}</th>
                <td class="p-3">{{$jobRequest->created_at}}</td>
            </tr>
            <tr>
                <th class="p-3 font-bold">{{__('ip')}}</th>
                <td class="p-3">{{$jobRequest->ip_address}}</td>
            </tr>
            <tr>
                <th class="p-3 font-bold">{{__('result')}}</th>
                <td class="p-3">
                  <span
                      class="font-bold {{$jobRequest->result == 'rejected' ? 'text-red-600' : ($jobRequest->result == 'accepted' ?  'text-green-600' : 'text-yellow-600')}}">
                            {{__($jobRequest->result)}}
                            </span>
                </td>
            </tr>
        </x-main::table>
        @include('employment::layouts.admin.sections.pdf-reader' ,['title'=>__('advantages') ,'open'=>'true','instance'=>$jobRequest])

    @endsection

    @section('aside')
        @include('employment::layouts.admin.sections.result-status' ,['open'=>'true','instance'=>$jobRequest ])
    @endsection

</x-main::admin-editor-layout>
