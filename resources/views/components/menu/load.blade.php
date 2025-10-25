@props(['menu'=>null])
@php
$menu=\Lareon\Modules\Menu\App\Models\Menu::query()->firstWhere('label' , $menu);
$items =$menu?->subs()->orderBy('position')->where('parent_id' , null)->orWhere('parent_id' , 0)->get();
@endphp
@if($menu && $items->count())
    <x-menu.lvl1 :items="$items" :id="$menu->label"/>
@endif
