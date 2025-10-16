@props(['name'=>'catalog_id' , 'value'=>null ,'open'=>false ,'accordion'=>true ,'multiple'=>false])
@php
    if (!\Illuminate\Support\Facades\Cache::has('allCatalogs')){
        \Illuminate\Support\Facades\Cache::put('allCatalogs' ,\Lareon\Modules\Catalog\App\Models\Catalog::query()->get(['id','title', 'file','featured_image']));
    }
    $catalogs=\Illuminate\Support\Facades\Cache::get('allCatalogs');
    $value = is_array($value) ? $value : [$value];
@endphp


<x-lareon::accordion.box :title="__('catalogs')" :open="false">
    <x-lareon::input.select aria-title="{{__('catalog')}}" id="{{$random}}" name="{{$name}}" class="block mt-1 w-full">
        <option value="" class="text-sm">
            {{__('none')}}
        </option>
        @foreach($catalogs as $cat)
            <option value="{{$cat->id}}"
                    class="text-sm {{$cat->parent_id =='0' ? 'font-bold' :''}}" {{in_array($cat->id , $value) ? 'selected' :''}}>
                {{$cat->title}}
            </option>
        @endforeach
    </x-lareon::input.select>
    <x-lareon::input.error :messages="$errors->get($stringifiedName)" class="mt-2"/>
    <x-lareon::input.error :messages="$errors->get($stringifiedName.'.*')" class="mt-2"/>
</x-lareon::accordion.box>


