@props(['value'=>[], 'placeholder'=>null, 'required'=>false , 'type'=>'text' ,'open'=>false ,'accordion'=>true ,'published_at'=>true] )
@php
    $random='publush__'.strtolower(\Illuminate\Support\Str::random(4)).rand(1000 ,9999);
    $requiredMark=$required ? ' <span class="text-red-600">*</spam> ' : '';
@endphp
<x-lareon::accordion.box :title="__('publish status')" :open="$open" :accordion="false">

    <x-lareon::input.select id="publishStatus_{{$random}}" class="block mt-1 w-full" name="publish_status"
                            aria-label="{{__('publish status')}}">
        @foreach(\Lareon\CMS\App\Enums\PublishStatusEnum::cases() as $case)
            <option
                value="{{ $case->value }}"
                {{ (old('publish_status', $value[0]?->value ?? null) == $case->value) ? 'selected' : '' }}
            >
                {{ __($case->getName()) }}
            </option>
        @endforeach
    </x-lareon::input.select>
    <x-lareon::input.error :messages="$errors->get('published_status')" class="mt-2"/>
  @if($published_at)
        <div>
            <br>
            <x-lareon::input.label for="publishAtInput_{{$random}}" :title="__('publish date') . $requiredMark"/>
            <x-lareon::input.time id="publishAtInput_{{$random}}" type="datetime-local" name="published_at" :value="old('published_at', $value[1] ?? '')" class="block w-full"/>
            <x-lareon::input.error :messages="$errors->get('published_at')" class="mt-2"/>
        </div>
  @endif

</x-lareon::accordion.box>
