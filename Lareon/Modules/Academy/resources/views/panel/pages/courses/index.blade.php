<x-lareon::panel-layout>
    @section('title', __('owned courses'))
    @section('description', __('here, you can see a list of your comments and edit them if possible'))
    @section('header.start')

    @endsection
    @if(count($courses))
        <ul class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
            @foreach($courses as $course)
                <li>
                    <div class="bg-slate-50 rounded-lg border-zinc-300 shadow">
                        <a href="{{$course->firstEpisodePath()}}">
                            <figure>
                                <img src="{{$course->featured_image}}" alt="{{$course->title}}" fetchpriority="low"
                                     decoding="async" loading="lazy" width="300" height="200" class="mx-auto w-full h-auto">
                                <figcaption class="p-3 text-sm text-center">
                                    {{$course->title}}
                                </figcaption>
                            </figure>
                        </a>
                    </div>
                </li>
            @endforeach
        </ul>
    @else
        <p class="text-center">
            {{__('no item has been found')}}.
        </p>
    @endif


</x-lareon::panel-layout>
