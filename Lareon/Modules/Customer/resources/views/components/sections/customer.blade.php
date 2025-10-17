@props(['open'=>true ,'value'=>[]])
@php
   $customers=\Lareon\Modules\Customer\App\Models\Customer::query()->pluck('id')->toArray();
@endphp
<x-main::accordion.single :title="__('customers')" :open="$open">
<section>
        <x-main::input-select id="customers" class="block w-full select-box" :multiple="true" name="customers[]">
            @foreach($customers as $customer)
                <option value="{{$customer->id}}"
                {{in_array($customer->id , $value) ? 'selected' :''}} >
                    {{$customer->title}}
                </option>
            @endforeach
        </x-main::input-select>
        <x-main::input-error :messages="$errors->get('customers')" class="mt-2"/>
</section>
</x-main::accordion.single>
