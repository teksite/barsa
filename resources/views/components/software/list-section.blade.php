@props(['items'=>[] ,'dark'=>false])
<section class="bg-zinc-100">
    <div class="bg-no-repeat bg-cover md:bg-theme-4 py-24">
        <div class="inner-container-wide">
            {!! $title ?? '' !!}
            {!! $content ?? '' !!}
         <x-software.list-box :items="$items" :dark="$dark"/>

        </div>
    </div>
</section>
