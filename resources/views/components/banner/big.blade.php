@props(['title'=>null, 'breadcrumb'=>null ,'image'=>null , 'fixed'=>true ,'overlayer'=>true , 'title_class'=>null])
<header id="primaryImage" {{$attributes->class(['class'=>"page-banner"])}} role="banner">
    <div class="bg-zinc-900 w-full min-h-screen-2/3 h-screen-2/3 bg-no-repeat bg-cover bg-center {{$fixed ? 'bg-fixed':''}}"  @if($image) style="background-image: url('{{$image}}')" @endif >
        <div class="w-full h-full flex items-center justify-center {{$overlayer ? 'bg-linear-to-tl  from-black/90 to-black/75' :''}}">
            <div class="grid gap-3 lg:grid-cols-2 inner-container h-full m-auto">
                <div class="flex items-center px-3">
                    <div>
                        @if($title)
                            <h1 class="text-zinc-50 !text-2xl {{$title_class}}">
                                {!! $title !!}
                            </h1>
                        @endif
                        @if($breadcrumb && count($breadcrumb))
                            <x-breadcrumb :items="$breadcrumb" class="text-zinc-200"/>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
