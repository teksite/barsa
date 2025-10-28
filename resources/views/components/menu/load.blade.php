@props(['menu'=>null])
@php
    $items=\Lareon\Modules\Menu\App\Models\Menu::query()->firstWhere('label' , $menu)?->treeItems() ?? collect([]);
@endphp
@if($menu && $items->count())
    <x-menu.lvl1 :items="$items" :label="$menu"/>
@endif
