<x-lareon::admin-list-layout>
    @section('title', __(':title list',['title'=>__('customers')]))
    @section('description', __('the customers section displays the level of trust from various businesses and helps the user evaluate the credibility of the platform'))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.customers.create')" :title="__('create a new one')" color="create" can="admin.customer.create"/>
        <x-lareon::link.trash :count="$count" :href="route('admin.customers.trash.index')" :title="__('trash :title',['title'=>__('customers')])" color="create" can="admin.customer.create"/>
    @endsection
    @section('list')
        <x-lareon::box>
            <x-lareon::table :headers="['id'=>'#',__('image'),'title'=>__('title'),'active'=>__('has page'),]">
                @if(count($customers))
                @foreach($customers as $key=>$customer)
                    <tr>
                        <td class="p-3">{{$customers->firstItem() + $key}}</td>
                        <td class="p-3"><img src="{{$customer->icon}}" alt="{{$customer->title}}" width="45" height="45" loading="lazy" decoding="async" fetchpriority="low"></td>
                        <td>{{$customer->title}}</td>
                        <td>{{__(\Lareon\Modules\Customer\App\Enums\ActiveStatusEnum::from($page->avtive ?? 0)->getName())}}</td>
                        <td>
                            <div class="action">
                                <x-lareon::link.show :href="$customer->path()"/>
                                <x-lareon::link.edit :href="route('admin.customers.edit' , $customer)" can="admin.customer.edit"/>
                                <x-lareon::link.delete :href="route('admin.customers.destroy' , $customer)" can="admin.customer.delete"/>
                            </div>
                        </td>
                    </tr>
                @endforeach
                @else
                    <tr>
                        <td colspan="6">
                            <p class="text-center">
                                {{__('no item has been found')}}.
                            </p>
                        </td>
                    </tr>
                @endif
            </x-lareon::table>
            {{$customers->appends($_GET)->links()}}
        </x-lareon::box>
    @endsection

</x-lareon::admin-list-layout>
