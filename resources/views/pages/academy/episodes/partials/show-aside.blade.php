<section class="p-2">
    <h2 class="text-blue-400 px-3 py-2 !mb-0">
        {{__('chapters')}}
    </h2>
    <hr class="my-3">
    <ul class="overflow-y-auto h-[475px] space-y-3">
        @foreach($course->chapters()->orderBy('order')->get() as $chapter)
            <li>
                <span class="ps-3 text-zinc-300 mb-3 block">
                    {{$chapter->title}}
                </span>
                <ul class="ps-3 space-y-6">
                    @foreach($chapter->episodes()->orderBy('order')->get() as $eps)
                        <li>
                            <div class="flex items-center gap-3">
                                @if(!auth()->check() || ($course->type === \Lareon\Modules\Academy\App\Enums\TypeEnum::PUBLIC && !auth()->user()->hasCourse($course)))
                                    <i class="tkicon stroke-red-600 fill-none stroke-2" size="16" data-icon="lock-closed"></i>
                                @else
                                    <i class="tkicon stroke-second_color {{$eps->path() === $episode->path() ?'fill-second_color_alt' :'fill-none'}}"
                                       size="8" data-icon="circle"></i>
                                @endif
                                <a href="{{route('courses.episodes.show' , [$course, $eps])}}"
                                   class=" text-sm {{$eps->path() == $episode->path() ?'text-second_color font-bold' :'text-zinc-200'}}">
                                    {{$eps->title}}
                                </a>

                            </div>
                            @if($eps->path() == $episode->path() && $episode->clips and count($episode->clips))
                                <ul class="space-y-3">
                                    @foreach($episode?->clips ?? [] as $clip)
                                        <li>
                                            <button class="seek-btn ps-6 text-slate-100 text-sm" data-video="episode-video" data-resolver="{{$episode->id}}" data-time="{{$clip['seconds']}}"> --  {{$clip['title']}}</button>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </li>

        @endforeach
    </ul>
</section>
