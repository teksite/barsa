@props(['type', 'template' => null, 'value' => null, 'accordion' => true, 'open' => false])

@php
    $dataPath = module_path('Theme', '/App/Theme/template.php');
    $data = file_exists($dataPath) ? require $dataPath : null;
    $componentsArray = $data[$type][$template] ?? null;

    if (empty($componentsArray)) return;
@endphp

@foreach($componentsArray as $temp)
    @php
        $name = $temp['key'];
        $isSelectAjax = $temp['template'] === 'sections.select-ajax';
        $title = $temp['label'] ?? ucfirst($name);
        $namespace= ($temp['namespace'] ?? 'lareon' ). '::';
    @endphp

    @if(!$isSelectAjax)
        <x-dynamic-component
            :component="$namespace . $temp['template']"
            :value="$value[$name] ?? null"
            :title="$title"
            :variants="$temp['variants'] ?? []"
            :accordion="$accordion"
            :open="$open"
            name="extra[{{ $name }}]"
        />
    @else
        @php
            $attr = $temp['attributes'] ?? [];
            [
                'multiple' => $multiple,
                'model' => $model,
                'required' => $required,
                'dataValue' => $dataValue,
                'dataLabel' => $dataLabel,
                'dataSearch' => $dataSearch,
                'url' => $url,
            ] = array_merge([
                'multiple' => true,
                'required' => false,
                'dataValue' => 'id',
                'dataLabel' => 'id',
                'dataSearch' => 'id',
                'url' => null,
            ], $attr);

            $key = $multiple ? "extra[$name][]" : "extra[$name]";
            $selected = old("extra.$name", $value[$name] ?? null);
        @endphp

        <x-lareon::sections.select-ajax
            :accordion="$accordion"
            :open="$open"
            :title="$title"
            name="{{ $key }}"
            :required="$required"
            :multiple="$multiple"
            :model="$model"
            dataValue="{{ $dataValue }}"
            dataLabel="{{ $dataLabel }}"
            dataSearch="{{ $dataSearch }}"
            :url="$url"
            :selected="$selected"
        />
    @endif
@endforeach
