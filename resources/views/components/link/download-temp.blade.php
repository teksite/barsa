@props(['title'=>__('download') , 'url'])
<x-link.outline :href="$url" size="md">
    <i class="tkicon stroke-current fill-none animate-bounce me-3" data-icon="download" size="20"></i>
    {{$title}}
</x-link.outline>
