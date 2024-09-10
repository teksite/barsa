<x-client-layout :seo="$seo">
<x-slot name="editAddressPage">{{route('admin.courses.index')}}</x-slot>

    <main id="page-content" class="courses-page">
        <section class="inner-container my-12">
            <div class="mb-12 flex items-center justify-end">
                <form action="" method="GET" id="category-filter-form">
                    <div class="flex items-center gap-3">
                        <x-input.label :value="__('category')" for="category"/>
                        <x-input.select title="انتخاب دسته بندی" name="group"
                                        onchange="document.getElementById('category-filter-form').submit()">
                            <option value="">{{__('show all')}}</option>
                            @foreach($groups as $group)
                                <option value="{{$group->title}}"
                                    {{request()->group == $group->title ? 'selected' : '' }} >
                                    {{$group->title}}
                                </option>
                            @endforeach
                        </x-input.select>
                    </div>
                </form>
            </div>

            @foreach($groups as $group)
                <div class="relative mb-12">
                    <h2>
                        {{$group->title}}
                    </h2>
                    <i class="tkicon circle-texture fill-gray-300  absolute -z-10 -start-6 -bottom-2 hidden md:block"  view-box="0 0 67 67" size="32"></i>
                </div>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-12">
                    @foreach($group->courses as $course)
                        @if($course->episodes->count())
                            <section class=course-item">
                                <x-box class="!p-0 overflow-hidden">
                                    <div class="flex flex-col h-full justify-between relative">
                                        <img class="w-full block" src="{{$course->featured_image}}" alt="{{$course->title}}" fetchpriority="auto" decoding="async" loading="lazy" width="300" height="200">
                                        @if($course->type->value == 'vip' && auth()->check() && auth()->user()->hasCourse($course))
                                            <i class="tkicon unlock fill-none stroke-green-600 absolute top-0 bg-slate-300 rounded-full p-1"
                                               size="15" title="{{__('you do not have access to this course')}}"></i>
                                        @elseif($course->type->value == 'public')
                                            <i class="tkicon unlock fill-none stroke-blue-600 absolute top-0 bg-slate-300 rounded-full p-1"
                                               size="15" title="دسترسی به این دوره را ندارید"></i>
                                        @else
                                            <i class="tkicon lock fill-none stroke-red-600 absolute top-0 bg-slate-300 rounded-full p-1"
                                               size="15" title="{{__('you do not have access to this course')}}"></i>
                                        @endif
                                        <div class="px-3 relative">
                                            <h3 class="!text-sm text-center mt-3 !mb-0">
                                                <a href="{{route('courses.episodes.show',[$course , $course->episodes->first()])}}">
                                                    {{$course->title}}
                                                </a>
                                            </h3>
                                            <hr class="my-3">
                                            <div class="text-sm flex justify-between items-center gap-1">
                                                <div class="flex justify-between items-center gap-1 text-gray-700 stroke-gray-700 relative z-10">
                                                    <i class="tkicon clock fill-none" size="16"></i>
                                                    <span class="mt-1">
                                                    {{convertSeconds($course->duration ,'string')}}
                                                </span>
                                                </div>
                                                <div>
                                                    <a href="{{route('courses.episodes.show',[$course , $course->episodes->first()])}}" title="{{__('visit :title' , ['title'=>$course->title])}}" class="regular font-bold text-sm ">
                                                        {{__('visit :title',['title'=>__('course')])}}
                                                    </a>
                                                </div>
                                            </div>
                                            <span class="bottom-0 start-0 w-3/4 h-16 rounded-full absolute bg-gray-200 translate-x-1/2 translate-y-1/2 -z-1 p-1"></span>
                                        </div>
                                    </div>
                                </x-box>
                            </section>
                        @endif
                    @endforeach
                </div>
            @endforeach
        </section>

{{--        @if($deprecatedCourses && $deprecatedCourses->count())--}}
{{--            <section class="inner-container">--}}
{{--                <div class="relative">--}}
{{--                    <h2>--}}
{{--                        {{__('expired courses')}}--}}
{{--                    </h2>--}}
{{--                    <i class="tkicon circle-texture fill-gray-300  absolute -z-10 -start-6 -bottom-2 hidden md:block"--}}
{{--                       view-box="0 0 67 67" size="32"></i>--}}
{{--                </div>--}}
{{--                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-3">--}}

{{--                    @foreach($deprecatedCourses as $course)--}}
{{--                        @if($course->episodes->count())--}}
{{--                            <section class=course-item">--}}
{{--                                <x-box class="!p-0 overflow-hidden">--}}
{{--                                    <div class="flex flex-col h-full justify-between relative">--}}
{{--                                        <img class="grayscale w-full block" src="{{$course->featured_image}}" fetchpriority="auto" decoding="async"--}}
{{--                                             alt="{{$course->title}}" loading="lazy" width="300" height="200">--}}
{{--                                        @if($course->type->value == 'vip' && auth()->check() && auth()->user()->hasCourse($course))--}}
{{--                                            <i class="tkicon unlock fill-none stroke-green-600 absolute top-0 bg-slate-300 rounded-full p-1 "--}}
{{--                                               size="15" title="دسترسی به این دوره را دارید"></i>--}}
{{--                                        @elseif($course->type->value == 'public')--}}
{{--                                            <i class="tkicon unlock fill-none stroke-blue-600 absolute top-0 bg-slate-300 rounded-full p-1"--}}
{{--                                               size="15" title="دسترسی به این دوره را ندارید"></i>--}}
{{--                                        @else--}}
{{--                                            <i class="tkicon lock fill-none stroke-red-600 absolute top-0 bg-slate-300 rounded-full p-1"--}}
{{--                                               size="15" title="دسترسی به این دوره را ندارید"></i>--}}
{{--                                        @endif--}}
{{--                                        <div class="px-3 my-3">--}}
{{--                                            <h3 class="!text-xs text-center !mb-0">--}}
{{--                                                <a href="{{route('courses.show',$course)}}">--}}
{{--                                                    {{$course->title}}--}}
{{--                                                </a>--}}
{{--                                            </h3>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </x-box>--}}
{{--                            </section>--}}
{{--                        @endif--}}
{{--                    @endforeach--}}
{{--                </div>--}}
{{--            </section>--}}
{{--        @endif--}}
    </main>


</x-client-layout>
