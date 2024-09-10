<x-main::admin-layout>
    @section('title' , __(':title list',['title'=>__('demands')]))
    @section('header-description' , __("in this window you can see all :title (:item)", ['title'=>__('job demands') ,'item'=>request()->get('o') ?? null]))

    @section('hero-start')
{{--        @foreach($jobOpportunities as $opportunity)--}}
{{--            <a href="{{request()->fullUrlWithQuery(['o'=>$opportunity->title])}}"--}}
{{--               class="text-xs text-center {{request()->get('o') ==$opportunity->title ? 'text-blue-400': 'underline underline-offset-2 text-blue-600 '}}">--}}
{{--                {{$opportunity->title}}--}}
{{--                ({{$opportunity->requestsJob->count()}})--}}
{{--            </a>--}}

{{--        @endforeach--}}

    @endsection
    @section('hero-end')
        <x-main::search/>
    @endsection

    <x-main::box>
        <x-main::table
            :header="['id'=>'#','name'=>__('name'),'phone'=>__('phone'),'email'=>__('email'),'result'=>__('result'),'created_at'=>__('created at'),'job_title'=> __('job title'),]">
            @if($demands?->count())
                @foreach($demands as $demand)
                    <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                        <td class="p-3">{{$demands->firstItem() + $loop->index}}</td>
                        <td class="p-3">{{$demand->name}}</td>
                        <td class="p-3">{{$demand->phone}}</td>
                        <td class="p-3">{{$demand->email}}</td>
                        <td class="p-3">
                            <span class="font-bold {{$demand->result == 'rejected' ? 'text-red-600' : ($demand->result == 'accepted' ?  'text-green-600' : 'text-yellow-600')}}">
                            {{$demand->result}}
                            </span>
                        </td>
                        <td class="p-3">{{dateAdapter($demand->created_at)}}</td>
                        <td class="p-3">{{$demand->job_title}}</td>
                        <td class="p-3">
                            <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                @can('job-opportunity-edit')
                                    <x-main::link-show
                                        :route="route('admin.occupations.demands.edit' , $demand)"
                                        title="{{$demand->name}}"/>
                                @endcan

                                @can('job-opportunity-delete')
                                    <x-main::link-delete
                                        :route="route('admin.occupations.demands.destroy' , $demand)"
                                        title="{{$demand->name}}"/>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="6" class="p-3">
                        <p class="text-center">
                            {{__('no item has been found')}}
                        </p>
                    </td>
                </tr>
            @endif
            @if($demands?->links())
                <x-slot:foot>
                    <tr>
                        <td colspan="4" class="p-3">
                            {{$demands->appends($_GET)->links()}}
                        </td>
                    </tr>
                </x-slot:foot>
            @endif
        </x-main::table>
    </x-main::box>
</x-main::admin-layout>
