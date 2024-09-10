<x-main::admin-layout>
    @section('title' , __(':title list',['title'=>__('customers')]))
    @section('header-description' , __("in this window you can see all :title", ['title'=>__('customers')]))

    @section('hero-start')
        @can('customer-create')
            <x-main::link-header :title="__('new :title',['title' =>__('customer')])" :href="route('admin.customers.create')"/>
        @endcan
    @endsection

    @section('hero-end')
        <x-main::search/>
    @endsection

    <x-main::box>
        <x-main::table :header="['id'=>'#',__('logo'),'title'=>__('title'),]">
            @if($customers->count())
                @foreach($customers as $customer)
                    <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                        <td class="p-3">{{$customers->firstItem() + $loop->index}}</td>
                        <td class="p-3">
                            <img width="50" src="{{$customer->icon}}" alt="{{__('featured image')}} {{$customer->title}}" loading="lazy" decoding="async" fetchPriority="low">
                        </td>
                        <td class="p-3">{{$customer->title}}</td>
                        <td class="p-3">
                            <div class="flex items-center justify-end invisible group-hover:visible gap-3">

                            @can('customer-edit')
                                    <x-main::link-edit :route="route('admin.customers.edit' , $customer)" title="{{$customer->name}}"/>
                                @endcan

                                @can('customer-delete')
                                <x-main::link-delete :route="route('admin.customers.destroy' , $customer)" title="{{$customer->name}}"/>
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
</x-main::admin-layout>
