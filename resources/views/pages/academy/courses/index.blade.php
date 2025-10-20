<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.academy.courses.index')}}</x-slot>

    <main id="page-content" class="courses-page" x-data="{ selectedGroup: '' }">
        <section class="inner-container my-12">
            <div class="mb-12 flex items-center justify-end">
                <div class="flex items-center gap-3">
                    <x-input.label :value="__('category')" for="category" />
                    <x-input.select title="{{__('choose category')}}" name="group" id="group-selector"
                                    x-model="selectedGroup">
                        <option value="">{{__('show all')}}</option>
                        @foreach($groups as $group)
                            <option value="{{$group->title}}" {{ request()->group == $group->title ? 'selected' : '' }}>
                                {{$group->title}}
                            </option>
                        @endforeach
                    </x-input.select>
                </div>
            </div>

            @foreach($groups as $group)
                <div x-show="selectedGroup === '' || selectedGroup === '{{ $group->title }}'"
                     class="relative mb-12">
                    <h2 data-title="{{$group->title}}">
                        {{$group->title}}
                    </h2>
                    <i class="tkicon fill-none stroke-gray-200 absolute -z-10 -start-6 -bottom-2 hidden md:block"
                       size="32" data-icon="circle-texture"></i>
                </div>
                <div x-show="selectedGroup === '' || selectedGroup === '{{ $group->title }}'"
                     class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-12">
                    @foreach($group->courses as $course)
                        @if($course->episodes->count())
                            <section class="course-item">
                                <x-box class="!p-0 overflow-hidden">
                                    <div class="flex flex-col h-full justify-between relative">
                                        <img class="w-full block" src="{{$course->featured_image}}"
                                             alt="{{$course->title}}" fetchpriority="auto" decoding="async"
                                             loading="lazy" width="300" height="200">
                                        <span class="bg-slate-300 p-1 rounded-full absolute top-0">
                                            @if($course->type->value == 'vip' && auth()->check() && auth()->user()->hasCourse($course))
                                                <i class="tkicon fill-none stroke-green-600" data-icon="lock-opened"
                                                   size="18" title="{{__('you have access to this course')}}"></i>
                                            @elseif($course->type->value == 'public')
                                                <i class="tkicon fill-none stroke-blue-600" data-icon="lock-opened"
                                                   size="18" title="{{__('you do not have access to this course')}}"></i>
                                            @else
                                                <i class="tkicon fill-none stroke-red-600" data-icon="lock-closed"
                                                   size="18" title="{{__('you do not have access to this course')}}"></i>
                                            @endif
                                       </span>
                                        <div class="px-3 relative">
                                            <h3 class="!text-sm text-center mt-3 !mb-0">
                                                <a href="{{ route('courses.episodes.show', [$course, $course->episodes->first()]) }}">
                                                    {{$course->title}}
                                                </a>
                                            </h3>
                                            <hr class="my-3">
                                            <div class="text-sm flex justify-between items-center gap-1">
                                                <div class="flex justify-between items-center gap-1 text-gray-700 stroke-gray-700 relative z-10">
                                                    <i class="tkicon clock fill-none" size="16"></i>
                                                    <span class="mt-1">{{ convertSeconds($course->duration, 'string') }}</span>
                                                </div>
                                                <div>
                                                    <a href="{{ route('courses.episodes.show', [$course, $course->episodes->first()]) }}"
                                                       title="{{__('visit :title', ['title'=>$course->title])}}"
                                                       class="regular font-bold text-sm ">
                                                        {{__('visit :title',['title'=>__('course')])}}
                                                    </a>
                                                </div>
                                            </div>
                                            <span class="bottom-0 start-0 w-1/2 h-16 rounded-e-full absolute bg-gray-200 translate-y-1/2 -z-1 p-1"></span>
                                        </div>
                                    </div>
                                </x-box>
                            </section>
                        @endif
                    @endforeach
                </div>
            @endforeach
        </section>
    </main>
</x-client-layout>
