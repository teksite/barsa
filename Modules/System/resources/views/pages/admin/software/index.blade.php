<x-main::admin-list-layout>
        @section('title' , __(':title list',['title'=>__('softwares')]))
        @section('header-description' , __("in this window you can see all :title of :item", ['title'=>__('software') ,'item'=>$solution->title]))

        @section('hero-start-section')
            @can('software-create')
                <x-main::link.header :title="__('new :title',['title' =>__('software')])" :href="route('admin.solutions.software.create',$solution)"/>
            @endcan
{{--                @can('software-delete')--}}
{{--                    <x-main::link.trash :route="route('admin.solutions.software.trash.index')" count="{{$trashCount}}"/>--}}
{{--                @endcan--}}
        @endsection
        @section('hero-end-section')
            <x-main::search/>
        @endsection

    @section('main')

        <x-main::box>
            <x-main::table :header="['id'=>'#','image' ,'title'=>'title' ,'status'=>'status','created_at'=>'created at',]">
                @if($softwares->count())
                    @foreach($softwares as $key=>$software)
                        <tr class="group hover:bg-slate-100">
                            <td class="p-3">{{$softwares->firstItem() + $key}}</td>
                            <td class="p-3"><img src="{{$software->featured_image}}" alt="{{$software->title}}" width="150" height="50"></td>
                            <td class="p-3">{{$software->title}}</td>
                            <td class="p-3">{{__($software->status->value)}}</td>
                            <td class="p-3">{{$software->created_at}}</td>
                            <td class="p-3">
                                <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                    <x-main::link.show :route="route('admin.solutions.software.show' , [$solution, $software])" title="{{$software->title}}"/>

                                @can('software-edit')
                                        <x-main::link.edit :route="route('admin.solutions.software.edit' , [$solution, $software])" title="{{$software->title}}"/>
                                @endcan

                                @can('software-delete')
                                    <x-main::link.delete :route="route('admin.solutions.software.destroy' , [$solution, $software])" title="{{$software->title}}"/>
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
                @if($softwares?->links())
                    <x-slot:foot>
                        <tr>
                            <td colspan="4" class="p-3">
                                {{$softwares->appends($_GET)->links()}}
                            </td>
                        </tr>
                    </x-slot:foot>
                @endif
            </x-main::table>
        </x-main::box>
    @endsection

</x-main::admin-list-layout>

