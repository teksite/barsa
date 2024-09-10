<x-main::admin-creator-layout>

    @section('title' , __(':title list',['title'=>__('attribute values')]))

    @section('header-description' , __("in this window you can see all :title and create new one", ['title'=>__('attribute values') . "($attribute->title)"]))

    @section('formRoute',route('admin.customers.attributes.values.index',$attribute))


    @section('hero-start')

        <x-main::link-header :title="__(':title list',['title' =>__('attributes')])" :href="route('admin.customers.attributes.create')"/>

    @endsection
    @section('hero-end')
        <x-main::search />
    @endsection

    @section('form')
        <h2 class="text-center">
            {{__('new :title',['title'=>__('values')])}}
        </h2>
        <hr class="my-3">
            <div class="my-3">
                <x-main::input-label for="value" value="{{__('value')}}"/>
                <x-main::input-text id="value" class="block mt-1 w-full" type="text" name="value" :value="old('value') "/>
                <x-main::input-error :messages="$errors->get('value')" class="mt-2"/>
            </div>
    @endsection


    @section('end-column')
        <x-main::box class="lg:col-span-2">
            <h2 class="text-center">
                {{__('list')}}
            </h2>
            <hr class="my-3">
            <x-main::table :header="['id'=>'#','value'=>__('value'),]">
                @if($values->count())
                    @foreach($values as $value)
                        <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                            <td class="p-3">{{$values->firstItem() + $loop->index}}</td>
                            <td class="p-3">{{$value->value}}</td>
                            <td class="p-3">
                                <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                    @can('customer-edit')
                                        <x-main::link-edit :route="route('admin.customers.attributes.values.edit' , [$attribute,$value])" title="{{$value->name}}"/>
                                        <x-main::link-delete :route="route('admin.customers.attributes.values.destroy' , [$attribute,$value])" title="{{$value->name}}"/>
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
                @if($values?->links())
                    <x-slot:foot>
                        <tr>
                            <td colspan="4" class="p-3">
                                {{$values->appends($_GET)->links()}}
                            </td>
                        </tr>
                    </x-slot:foot>
                @endif
            </x-main::table>
        </x-main::box>

    @endsection

</x-main::admin-creator-layout>
