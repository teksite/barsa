@props(['value'=>null ,'items'=>[], 'required'=>false ,'open'=>false ,'accordion'=>false] )
@props(['open'=>true ,'accordion'=>false ,'value'=>0])
<div>
    <x-lareon::accordion.box :title="__('chapter')" :open="$open" :accordion="$accordion ?? false">
        <x-lareon::input.select aria-label="{{__('chapter')}}" id="type" class="block w-full" name="chapter_id">
            @foreach($items ?? [] as $id=>$title)
                <option {{ $id == $value ? 'selected': ''}}  value="{{$id}}">
                    {{$title}}
                </option>
            @endforeach
        </x-lareon::input.select>
    </x-lareon::accordion.box>
    <x-lareon::input.error :messages="$errors->get('type')" class="mt-2"/>
</div>
