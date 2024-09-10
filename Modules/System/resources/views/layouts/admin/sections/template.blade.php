@props(['open'=>true ,'folder'])
@php
    $templates=[];
    $directory = base_path("resources/views/pages/client/modules/software/$folder");
    $bladeFiles =  \Illuminate\Support\Facades\File::glob($directory . '/*.blade.php');
    foreach ($bladeFiles as $bladeFile) {
        $fileName = pathinfo($bladeFile, PATHINFO_FILENAME);
        $templates[]= $variable = substr($fileName, 0, strpos($fileName, ".blade"));
    }
@endphp
<x-main::accordion-editor :title="__('template')" :open="$open">
    <x-main::input-select id="templates" class="block w-full" name="template">
        @if(count($templates))
            @foreach($templates as $template)
                <option value="{{$template}}" {{isset($instance) && $instance->template == $template ? 'selected' : ''}} >
                    {{$template}}
                </option>
            @endforeach
        @endif
    </x-main::input-select>
    <x-main::input-error :messages="$errors->get('template')" class="mt-2"/>
</x-main::accordion-editor>
