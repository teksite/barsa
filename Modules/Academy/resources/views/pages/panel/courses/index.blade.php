<x-main::panel-layout>
    @section('title',__('available courses'))
    @section('hero-start')
        <h2>
            {{__('all :title',['title'=>__('courses')])}}
        </h2>
    @endsection
    @section('hero-end')

    @endsection
    <section>
            @if($courses->count())
                <ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                    @foreach($courses as $course)
                        <li>
                            <x-main::box class="!p-0 overflow-hidden">
                                <img src="{{$course->featured_image}}" alt="{{$course->title}}" width="900"
                                     height="600" class="w-full h-auto" loading="lazy" fetchPriority="low"
                                     decoding="async">
                                <span class="text-center block my-3 p font-bold">
                                    <a href="{{$course->path()}}">
                                        {{$course->title}}
                                    </a>
                                </span>
                            </x-main::box>
                        </li>
                    @endforeach

                </ul>
            @else
                <div>
                    <p class="text-center">
                        {{__('no item has been found')}}.
                    </p>
                </div>
            @endif
        </section>
</x-main::panel-layout>
