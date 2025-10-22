@props(['type' ,'template'=>null ,'value'=>null ,'accordion'=>true , 'open'=>false])
@php
    $data=require_once(base_path('Lareon/Modules/Theme/App/Theme/template.php')) ?? null;

    $componentsArray= ( $type && $template && $data && isset($data[$type][$template])) ? $data[$type][$template] : null;
    if (is_null($componentsArray)) return;

@endphp

@foreach($componentsArray as $temp)
    @php($name= $temp['key'])
    <x-dynamic-component :component="'lareon::' . $temp['template']"
                         :value="$value[$name] ?? null"
                         :title="$temp['label']"
                         name="extra[{{$name}}]"
                         :accordion="$accordion ??true" :open="$open ?? false"/>

@endforeach

