@props(['items'=>[] ,'dark'=>false])
<section class="{{$dark ? 'bg-zinc-900' : 'bg-zinc-100'}}">
    <div class="repeat bg-contain md:bg-theme-4 py-24">
        <div class="inner-container-wide">
            {!! $title ?? '' !!}
            {!! $content ?? '' !!}
            <x-software.list-box :items="$items" :dark="$dark"/>
        </div>
    </div>
</section>
