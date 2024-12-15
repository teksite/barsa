<x-main::admin-list-layout>
        @section('title' , __(':title list',['title'=>__('customers')]))
        @section('header-description' , __("in this window you can see all :title", ['title'=>__('customers')]))

        @section('hero-start-section')
            @can('customer-create')
                <x-main::link.header :title="__('new :title',['title' =>__('customer')])" :href="route('admin.customers.create')"/>
            @endcan
                @can('customer-delete')
                    <x-main::link.trash :route="route('admin.customers.trash.index')" count="{{$trashCount}}"/>
                @endcan
        @endsection
        @section('hero-end-section')
            <x-main::search/>
        @endsection

    @section('main')

        <x-main::box>
            <x-main::table :header="['id'=>'#','image' ,'title'=>'title' ,'active'=>'active','created_at'=>'created at',]">
                @if($customers->count())
                    @foreach($customers as $key=>$customer)
                        <tr class="group hover:bg-slate-100">
                            <td class="p-3">{{$customers->firstItem() + $key}}</td>
                            <td class="p-3"><img src="{{$customer->icon}}" alt="{{$customer->title}}" width="75" height="75"></td>
                            <td class="p-3">{{$customer->title}}</td>
                            <td class="p-3">{{__($customer->active)}}</td>
                            <td class="p-3">{{$customer->created_at}}</td>
                            <td class="p-3">
                                <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                    @can('customer-edit')
                                        <x-main::link.edit :route="route('admin.customers.edit' , $customer)" title="{{$customer->title}}"/>
                                    @endcan
                                        <x-main::link.show :route="route('admin.customers.show' , $customer)" title="{{$customer->title}}"/>

                                    @can('customer-delete')
                                        <x-main::link.delete :route="route('admin.customers.destroy' , $customer)" title="{{$customer->title}}"/>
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
                @if($customers?->links())
                    <x-slot:foot>
                        <tr>
                            <td colspan="4" class="p-3">
                                {{$customers->appends($_GET)->links()}}
                            </td>
                        </tr>
                    </x-slot:foot>
                @endif
            </x-main::table>
        </x-main::box>
    @endsection

</x-main::admin-list-layout>

