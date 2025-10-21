@props(['name'=>'group_id' , 'value'=>null ,'open'=>false ,'accordion'=>true  ,"items"=>[]])

<x-lareon::accordion.box :title="__('group')" :open="$open" :accordion="$accordion">
    <x-lareon::input.select aria-title="{{__('group')}}" id="group-software" name="group_id" class="block mt-1 w-full">
        <option value="" class="text-sm">
            {{__('none')}}
        </option>
        @foreach($items as $id=>$title)
            <option value="{{$id}}" {{$id == $value ? 'selected' :''}}>
                {{$title}}
            </option>
        @endforeach
    </x-lareon::input.select>
    <x-lareon::input.error :messages="$errors->get('group_id')" class="mt-2"/>
</x-lareon::accordion.box>


