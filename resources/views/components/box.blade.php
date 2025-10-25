@props(['dark'=>false])
    @php
      $classes= $dark ? 'bg-zinc-900 bordering' :' bg-white';
    @endphp
<div {{$attributes->merge(["class"=>"p-3 rounded-2xl shadow $classes"])}}>
    {{$slot ?? ''}}
</div>
