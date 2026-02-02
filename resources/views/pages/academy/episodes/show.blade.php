<x-client-layout :seo="$seo">

    <x-slot name="editAddressPage">{{route('admin.academy.courses.episodes.edit',[$course , $episode])}}</x-slot>

    <main class="inner-container">
        <div class="mt-9">
            <h1>
                {{$episode->title}}
            </h1>
            <x-breadcrumb :items="$episode->breadcrumb()" class="mb-3"/>

            <div class="bg-zic-50 bordering rounded-s overflow-hidden">
                <div class="grid  2xl:grid-cols-7 gap-3 md:gap-0">
                    <aside class=" 2xl:col-span-2 bg-zinc-900 order-2 2xl:order-1" id="episode-aside-section">
                        <div class="bg-no-repeat bg-cover bg-fixed bg-theme-1">
                            @include('pages.academy.episodes.partials.show-aside', [$course ,$episode])
                        </div>
                    </aside>
                    <div class=" 2xl:col-span-5 order-1 2xl:order-2">
                        <div id="video-section p-1" class="video-section aspect-video">
                            @if(isset($status['canWatch']) && $status['canWatch'])
                                <x-video.player :src="$episode->m3u8" :poster="$episode->featured_image" type="m3u8" videoId="{{$episode->id}}" :checkUrl="route('ajax.courses.episodes.check-time')"/>
                            @else
                                <div
                                    class="w-full h-full flex flex-col justify-center items-center bg-no-access-video bg-center bg-no-repeat bg-cover">
                                    <i class="tkicon fill-none stroke-red-600" data-icon="lock-access" size="48"></i>
                                    <p class="text-zinc-50 text-center font-bold px-6 text-sm lg:text-base">
                                        {!! $status['message'] ?? '' !!}
                                    </p>
                                </div>

                            @endif
                            <p class="text-red-600 px-3 text-center mt-6">
                                {{__('to load videos deactivate your vpn or proxy and use an IP from IRAN')}}
                            </p>
                            @if($episode?->clips && count($episode?->clips))
                                <ul class="p-63 clip-description-list">
                                    @foreach($episode?->clips ?? [] as $clip)
                                        <li class="clip-description hidden" data-time="{{$clip['seconds']}}">
                                            <h4>
                                                {{$clip['title'] ?? ''}}

                                            </h4>
                                            <p class="text-sm">
                                                {!! $clip['description'] ?? '' !!}
                                            </p>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="my-3 bordering p-3 rounded-b-lg">
            <div class="grid md:grid-cols-2 gap-3 my-3">
                <div class="space-y-2">
                    <div class="text mb-0 text-sm flex gap-3">
                        <span class="font-bold flex items-center gap-1">
                           <i class="tkicon fill-none stroke-current" size="20" data-icon="book-closed"></i>
                           {{__('course')}}:
                        </span>
                        {{$course->title}}
                    </div>
                    <div class="text mb-0 text-sm flex gap-3">
                        <span class="font-bold flex items-center gap-1">
                           <i class="tkicon fill-none stroke-current" size="20" data-icon="user"></i>
                           {{__('mentor')}}:
                        </span>
                        <span>
                            {{$course->mentor ?? __(config('app.name'))}}
                      </span>
                    </div>
                    <div class="text mb-0 text-sm flex gap-3 items-center">
                       <span class="font-bold flex items-center gap-1">
                            <i class="tkicon fill-none stroke-current" size="20" data-icon="hourglass"></i>
                           {{__('duration')}}:
                       </span>
                        <span dir="ltr">
                           {{$episode->duration ? convertSeconds((int)$episode->duration ) : '-'}}
                       </span>

                    </div>
                </div>
                <div class="space-y-2">
                    <div class="text mb-0 text-sm flex gap-3 items-center">
                        <span class="font-bold flex items-center gap-1">
                             <i class="tkicon fill-none stroke-current" size="20" data-icon="tag"></i>
                             {{__('tags')}}:
                        </span>
                        {{$episode->tags->pluck('title')->implode(',')}}
                    </div>
                    <div class="text mb-0 text-sm flex gap-3">
                        <div class="flex items-center justify-end gap-6">
                            @if($episode->file)
                                @if(auth()->check() && auth()->user()->hasCourse($course))
                                    <x-link.solid :href="\Illuminate\Support\Facades\URL::temporarySignedRoute('downloads.get',now()->addDay(), ['file'=>$episode->file])"
                                                  size="md" color="secondary" download target="_blank">
                                        {{__('download :title' ,['title'=>__('file')])}}
                                    </x-link.solid>
                                @endif
                            @endif
                            @if($episode->mp4 && ($course->type==\Lareon\Modules\Academy\App\Enums\TypeEnum::PUBLIC || $episode->type==\Lareon\Modules\Academy\App\Enums\TypeEnum::PUBLIC || (auth()->check() && auth()->user()->hasCourse($course))))
                                @can('client-episode-download')
                                    <x-link.solid rel="nofollow"
                                                  :href="\Illuminate\Support\Facades\URL::temporarySignedRoute('downloads.get',now()->addDay(), ['url'=>$episode->mp4])"
                                                  size="md" color="primary">
                                        {{__('download :title' ,['title'=>__('video')])}}
                                    </x-link.solid>
                                @endcan
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <section class="mb-12 ">
            <div class="grid gap-6 md:grid-cols-2">
                @if($episode->relatedCourses->count())
                    <section class="py-3">
                        <h3 class="">{{__('related courses')}}</h3>
                        <ul class="list-disc list-inside">
                            @foreach($episode->relatedCourses as $relative)
                                <li>
                                    <a href="{{$relative->path()}}" class="regular text-sm">{{$relative->title}}</a>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif
                @if($episode->relatedEpisodes->count())
                    <section class="py-3">
                        <h3 class="">{{__('related episodes')}}</h3>
                        <ul class="list-disc list-inside">
                            @foreach($episode->relatedEpisodes as $relative)
                                <li>
                                    <a href="{{$relative->path()}}" class="regular text-sm">{{$relative->title}}</a>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </div>
        </section>

        @if($episode->body)
            <section class="mb-12">
                <h2>
                    {{__('explanations')}}
                </h2>
                {!! $episode->body !!}
            </section>
        @endif
    </main>
</x-client-layout>
