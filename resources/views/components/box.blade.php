@props(['dark'=>false])
    @php
      $classes= ($dark ?? false) ? 'bg-zinc-900 bordering' :' shadow bg-white';
    @endphp
<div {{$attributes->merge(["class"=>"p-3 rounded-2xl $classes"])}}>
    {{$slot ?? ''}}
</div>
