@props(['value'=>[],'excerpt'=>false])
@php
$posts=\Lareon\Modules\Blog\App\Models\Post::query()->select(['title','slug','featured_image' ,'excerpt'])->whereIn('id',$value)->get()
 @endphp
@if($posts->count())
    <ul class="grid grid-6 md:grid-cols-2 lg:grid-cols-4 items-start gap-6">
        @foreach($posts  as $post)
                <li class="h-full">
                    <x-box class="h-full">
                        <article class="flex flex-col h-full justify-between">
                            <header>
                                <figure class="text-center rounded-lg overflow-hidden">
                                    <img src="{{$post->featured_image}}" alt="{{$post->title}}" width="900" height="600" class="w-full h-auto" loading="lazy" fetchpriority="low" decoding="async">
                                    <figcaption class="mt-3 font-bold p !text-center">
                                        {{$post->title}}
                                    </figcaption>
                                </figure>
                            </header>
                            @if($excerpt)
                               <div>
                                   <p class="text-center">
                                       {!! $post->excerpt !!}
                                   </p>
                               </div>
                            @endif
                            <div class="text-center mt-3">
                                <a class="link-regular regular" href="{{$post->path()}}">{{__('read more')}}</a>
                            </div>

                        </article>
                    </x-box>
                </li>

            @endforeach
    </ul>

@endif
