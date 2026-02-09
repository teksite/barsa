<section class="p-2">
    <h2 class="text-blue-400 px-3 py-2 !mb-0">
        {{__('chapters')}}
    </h2>
    <hr class="my-3">
    <ul class="overflow-y-auto h-[475px] space-y-3 px-3 pb-6">
        @foreach($course->chapters()->orderBy('order')->get() as $chapter)
            @php($isActive =$course->chapters()->count() === 1 || $chapter->episodes->contains(fn($e) => $e->path() === $episode->path()))
            <li>
                <div x-data="{open:  @js($isActive) }" class=" border border-zinc-600 transition duration-150 ease-in-out xbox rounded-xl" role="region" aria-labelledby="replies-button">
                    <button @click="open=!open" x-bind:title="open ? '{{__('close')}}' : '{{__('open')}}'" x-bind:aria-expanded="open" aria-label="{{__('toggle open and close chapter')}}" type="button" role="button"
                            class="text-zinc-300 {{$isActive ? 'bg-zinc-600' : ''}} rounded-xl p-3 flex items-center justify-between gap-3 w-full text-xs cursor-pointer" id="replies-button-{{$loop->iteration}}"
                            :class="{'bg-zinc-600': open,'bg-transparent': !open }">
                               <span>
                                   {{$chapter->title}}
                               </span>

                        <span class="transition-transform duration-300" :class="{ 'rotate-90': open }" >
                            >
                        </span>
                    </button>
                    <div class="px-1 mt-3" x-show="open" x-cloak
                         x-transition:enter="transition-transform transition-opacity ease-out duration-300"
                         x-transition:enter-start="opacity-0 transform"
                         x-transition:enter-end="opacity-100 transform translate-y-0"
                         x-transition:leave="transition ease-in duration-300"
                         x-transition:leave-end="opacity-0 transform">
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
                                                    <button class="seek-btn ps-6 text-slate-100 text-sm" data-video="episode-video" data-resolver="{{$episode->id}}" data-time="{{$clip['seconds']}}"> -- {{$clip['title']}}</button>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </li>
        @endforeach
    </ul>

</section>
