<x-main::admin-list-layout>
        @section('title' , __(':title list',['title'=>__('solutions')]))
        @section('header-description' , __("in this window you can see all :title", ['title'=>__('solutions')]))

        @section('hero-start-section')
            @can('software-create')
                <x-main::link.header :title="__('new :title',['title' =>__('solution')])" :href="route('admin.solutions.create')"/>
            @endcan
{{--                @can('software-delete')--}}

{{--                    <x-main::link.trash :route="route('admin.solutions.trash.index')" count="{{$trashCount}}"/>--}}
{{--                @endcan--}}
        @endsection
        @section('hero-end-section')
            <x-main::search/>
        @endsection

    @section('main')

        <x-main::box>
            <x-main::table :header="['id'=>'#','image' ,'title'=>'title' ,'status'=>'status','created_at'=>'created at',]">
                @if($solutions->count())
                    @foreach($solutions as $key=>$solution)
                        <tr class="group hover:bg-slate-100">
                            <td class="p-3">{{$solutions->firstItem() + $key}}</td>
                            <td class="p-3"><img src="{{$solution->featured_image}}" alt="{{$solution->title}}" width="150" height="50"></td>
                            <td class="p-3">{{$solution->title}}</td>
                            <td class="p-3">{{__($solution->status->value)}}</td>
                            <td class="p-3">{{$solution->created_at}}</td>
                            <td class="p-3">
                                <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                    <x-main::link.show :route="route('admin.solutions.show' , $solution)" title="{{$solution->title}}"/>
                                    <x-main::link.sub :route="route('admin.solutions.software.index' ,$solution)" title="{{$solution->name}}"/>
                                @can('software-edit')
                                        <x-main::link.edit :route="route('admin.solutions.edit' , $solution)" title="{{$solution->title}}"/>
                                @endcan
                                @can('software-delete')
                                    <x-main::link.delete :route="route('admin.solutions.destroy' , $solution)" title="{{$solution->title}}"/>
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
                @if($solutions?->links())
                    <x-slot:foot>
                        <tr>
                            <td colspan="4" class="p-3">
                                {{$solutions->appends($_GET)->links()}}
                            </td>
                        </tr>
                    </x-slot:foot>
                @endif
            </x-main::table>
        </x-main::box>
    @endsection

</x-main::admin-list-layout>

