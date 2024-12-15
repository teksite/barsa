<x-main::admin-list-layout>
        @section('title' , __(':title list',['title'=>__('opportunities')]))
        @section('header-description' , __("in this window you can see all :title", ['title'=>__('opportunities')]))

        @section('hero-start-section')
            @can('job-opportunity-create')
                <x-main::link.header :title="__('new :title',['title' =>__('opportunity')])" :href="route('admin.occupations.opportunities.create')"/>
            @endcan
{{--                @can('job-opportunity-delete')--}}
{{--                    <x-main::link.trash :route="route('admin.occupations.opportunities.trash.index')" count="{{$trashCount}}"/>--}}
{{--                @endcan--}}
        @endsection
        @section('hero-end-section')
            <x-main::search/>
        @endsection

    @section('main')

        <x-main::box>
            <x-main::table :header="['id'=>'#','title'=>'title' ,'status'=>'status','created_at'=>'created at',]">
                @if($opportunities->count())
                    @foreach($opportunities as $key=>$opportunity)
                        <tr class="group hover:bg-slate-100">
                            <td class="p-3">{{$opportunities->firstItem() + $key}}</td>
                            <td class="p-3">{{$opportunity->title}}</td>
                            <td class="p-3">{{__($opportunity->status->value)}}</td>
                            <td class="p-3">{{$opportunity->created_at}}</td>
                            <td class="p-3">
                                <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                    @can('job-opportunity-edit')
                                        <x-main::link.edit :route="route('admin.occupations.opportunities.edit' , $opportunity)" title="{{$opportunity->title}}"/>
                                    @endcan
                                        <x-main::link.show :route="route('admin.occupations.opportunities.show' , $opportunity)" title="{{$opportunity->title}}"/>

                                    @can('job-opportunity-delete')
                                        <x-main::link.delete :route="route('admin.occupations.opportunities.destroy' , $opportunity)" title="{{$opportunity->title}}"/>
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
                @if($opportunities?->links())
                    <x-slot:foot>
                        <tr>
                            <td colspan="4" class="p-3">
                                {{$opportunities->appends($_GET)->links()}}
                            </td>
                        </tr>
                    </x-slot:foot>
                @endif
            </x-main::table>
        </x-main::box>
    @endsection

</x-main::admin-list-layout>

