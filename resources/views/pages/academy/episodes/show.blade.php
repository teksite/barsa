<x-client-layout :seo="$seo">

<x-slot name="editAddressPage">{{route('admin.courses.episodes.edit',[$course , $episode])}}</x-slot>

    <main class="inner-container">
        <div class="mt-9">
            <h1>
                {{$episode->title}}
            </h1>
            <x-breadcrumb :items="$episode->breadcrumb()" class="mb-3"/>

            <div class="bg-white dark:bg-slate-800 border border-slate-200 rounded-s overflow-hidden">
                <div class="grid  2xl:grid-cols-7 gap-3 md:gap-0">
                    <aside class=" 2xl:col-span-2 bg-zinc-900 order-2 2xl:order-1" id="episode-aside-section">
                        <div class="bg-no-repeat bg-cover bg-fixed bg-theme-1">
                            @include('pages.academy.episodes.partials.show-aside', [$course ,$episode])
                        </div>
                    </aside>
                    <div class=" 2xl:col-span-5 order-1 2xl:order-2">
                        <div id="video-section p-1" class="video-section aspect-video">
                            @if($episode->video)
                                @if($course->type->value == 'public' || $episode->type->value=='public')
                                    <div id="video-box" class="video-js-box vim-css">
                                        <video id="episode-video" class="video-js aspect-video block w-full h-auto"
                                               controls data-saver="true"
                                               poster="{{$episode->featured_image}}">
                                            <source src="{{$episode->video}}" type="application/x-mpegURL">
                                            <p class="vjs-no-js">
                                                {{__('active your JavaScript in your browser')}}
                                            </p>
                                        </video>
                                    </div>
                                @else
                                    @if(auth()->check())
                                        @if(auth()->user()->hasCourse($course))
                                            <div id="video-box" class="video-js-box vim-css">
                                                <video id="episode-video" crossorigin="use-credentials"
                                                       class="video-js aspect-video block w-full h-auto"
                                                       controls
                                                       poster="{{$episode->featured_image}}">
                                                    <source src="{{$episode->video}}" type="application/x-mpegURL">
                                                    <p class="vjs-no-js">
                                                        {{__('active your JavaScript in your browser')}}
                                                    </p>
                                                </video>

                                            </div>
                                        @else
                                            <div
                                                class="w-full h-full flex flex-col justify-center items-center bg-no-access-video bg-center bg-no-repeat bg-cover">
                                                <i class="tkicon lock-access fill-none stroke-red-700" size="48"></i>
                                                <p class="text-white text-center font-bold px-6 text-sm lg:text-base">
                                                    {{__('dear :name, unfortunately you do not have permission to watch this video. if it is necessary you can call :site',['site'=>config('app.name'),'name'=>auth()->user()->name])}}
                                                </p>
                                            </div>
                                        @endif
                                    @else
                                        <div
                                                class="w-full h-full flex flex-col justify-center items-center bg-no-access-video bg-center bg-no-repeat bg-cover">
                                            <i class="tkicon lock-access fill-none stroke-red-700" size="48"></i>
                                            <p class="text-white text-center font-bold px-6 text-sm lg:text-base">
                                                {{__('you should login to your account to watch this video.')}}
                                                <a class="font-bold text-secondary-700"
                                                   href="{{route('login')}}">{{__('login')}}</a>
                                            </p>
                                        </div>
                                    @endif
                                @endif
                            @else
                                <div
                                        class="w-full h-full flex flex-col justify-center items-center bg-no-access-video bg-center bg-no-repeat bg-cover">
                                    <i class="tkicon lock-access fill-none stroke-red-700" size="48"></i>
                                    <p class="text-white text-center font-bold px-6 text-sm lg:text-base">
                                        {{__('the video is not available right now. please try later.')}}
                                    </p>

                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="mb-3 border-2 border-slate-200 dark:border-slate-600 p-3 rounded-b-lg">
            <p class="text-red-600 px-3 text-center">
                {{__('to load videos deactivate your vpn or proxy and use an IP from IRAN')}}
            </p>
            <hr>
            <div class="grid md:grid-cols-2 gap-3 my-3">
                <div class="space-y-2">
                    <div class="text-gray-700 dark:text-gray-200 text-sm flex gap-3">
                        <span class="font-bold flex items-center">
                                 <i class="tkiconbook-closedfill-none stroke-gray-700 dark:stroke-gray-300"></i>
                                {{__('course')}}:
                        </span>
                        {{$course->title}}
                    </div>
                    <div class="text-gray-700 dark:text-gray-200 text-sm flex gap-3">
                        <span class="font-bold flex items-center">
                                 <i class="tkicon user fill-none stroke-gray-700 dark:stroke-gray-300"></i>
                                {{__('mentor')}}:
                        </span>
                        <span>
                            {{$course->mentor}}
                      </span>
                    </div>
                    <div class="text-gray-700 dark:text-gray-200 text-sm flex gap-3 items-center">
                        @if($episode->duration != "0")
                            <span class="font-bold flex items-center">
                                 <i class="tkicon hourglass fill-none stroke-gray-700 dark:stroke-gray-300"></i>
                                {{__('duration')}}:
                            </span>
                            <span dir="ltr">
                                {{convertSeconds($episode->duration , 'string')}}
                            </span>
                        @endif

                    </div>
                </div>
                <div class="space-y-2">
                    <div class="text-gray-700 dark:text-gray-200 text-sm flex gap-3">
                        <span class="font-bold flex items-center">
                                 <i class="tkicon tag fill-none stroke-gray-700 dark:stroke-gray-300"></i>
                                {{__('tags')}}:
                        </span>
                        {{$episode->tags->pluck('title')->implode(',')}}
                    </div>
                    <div class="text-gray-700 dark:text-gray-200 text-sm flex gap-3">
                        <div class="flex items-center justify-end gap-6">
                            @if($episode->file)
                                @if(auth()->check() && auth()->user()->hasCourse($course))
                                    <a
                                            href="{{\Illuminate\Support\Facades\URL::temporarySignedRoute('courses.episodes.downloads.file',now()->addDay(),
                                        ['course'=>$course , 'episode'=>$episode, 'path'=>$episode->file])}}"
                                            class="bg-secondary-600 hover:bg-secondary-900 text-white font-semibold px-3 py-1 rounded text-sm">
                                        {{__('download file')}}
                                    </a>
                                @endif
                            @endif
                            @if($episode->downloadable)
                                @if($course->type=='public' || $episode->type=='public' || (auth()->check() && auth()->user()->hasCourse($course)))
                                    @can('client-episode-download')
                                        <a download="{{\Illuminate\Support\Str::random()}}"
                                           href="{{\Illuminate\Support\Facades\URL::temporarySignedRoute('courses.episodes.downloads.video',now()->addDay(),
                                        ['course'=>$course , 'episode'=>$episode, 'path'=>$episode->downloadable])}}"
                                           class="bg-blue-600 hover:bg-blue-900 text-white font-semibold px-3 py-1 rounded text-sm">
                                            {{__('download video')}}
                                        </a>
                                    @endcan
                                @endif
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
            <section class="inner-container mb-12">
                <h2>
                    {{__('explanations')}}
                </h2>
                {!! $episode->body !!}
            </section>
        @endif
    </main>
</x-client-layout>
