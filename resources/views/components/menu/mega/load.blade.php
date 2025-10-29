@props(['items'=>[] ,'id'=>null])
@if($items->count())
    <div {{$attributes->merge(['class'=>'absolute z-20 inset-x-0 w-11/12 max-w-5xl mx-auto top-10  rounded-lg border border-zinc-200 shadow-lg p pt-3 pb-6 px-2  mt-6 text-sm bg-zinc-50'])}} x-show="dropdownOpen" @click.away="dropdownOpen=false" x-cloak  role="region"
         x-transition:enter="ease-out duration-200" x-transition:enter-start="translate-y-2" x-transition:enter-end="translate-y-0" :class="dropdownOpen ? '' : 'hidden'" style="display: none;">
        <x-menu.mega.level-1 :items="$items"/>
    </div>
@endif
