<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.pages.edit',$page)}}</x-slot>

    <main id="page-content" class="courses-page" x-data="{ selectedGroup: '' }">
        <section class="inner-container my-12">
            <div class="mb-12 flex items-center justify-end">
                <div class="flex items-center gap-3">
                    <x-input.label :title="__('category')" for="category"/>
                    <x-input.select title="{{__('choose category')}}" name="group" id="group-selector" x-model="selectedGroup">
                        <option value="">{{__('show all')}}</option>
                        @foreach($groups as $group)
                            <option class="text-sm" value="{{$group->title}}" {{ request()->group == $group->title ? 'selected' : '' }}>
                                {{$group->title}}
                            </option>
                        @endforeach
                    </x-input.select>
                </div>
            </div>

            @foreach($groups as $group)
               @if($group->id === 2)
                   @continue

               @endif
                <div x-show="selectedGroup === '' || selectedGroup === '{{ $group->title }}'"
                     class="flex items-center gap-3 mb-12">
                    <i class="tkicon fill-zinc-300 stroke-zinc-300 hidden md:block" size="32" data-icon="circle-texture"></i>
                    <h2 data-title="{{$group->title}}" class="text-zinc-600 !mb-0">
                        {{$group->title}}
                    </h2>
                </div>
                <div x-show="selectedGroup === '' || selectedGroup === '{{ $group->title }}'"
                     class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-12">
                    @foreach($group->courses as $course)
                        @if($course->episodes->count())
                            <section class="course-item h-full">
                                <x-box class="!p-0 overflow-hidden h-full">
                                    <div class="flex flex-col h-full justify-between relative">
                                        <img class="w-full block" src="{{$course->featured_image}}" alt="{{$course->title}}" fetchpriority="auto" decoding="async" loading="lazy" width="300" height="200">
                                        <span class="bg-zinc-300 p-1 rounded-full absolute top-0">
                                            @if($course->type == \Lareon\Modules\Academy\App\Enums\TypeEnum::VIP && auth()->check() && auth()->user()->hasCourse($course))
                                                <i class="tkicon fill-none stroke-green-600 stroke-2" data-icon="lock-opened"
                                                   size="18" title="{{__('you have access to this course')}}"></i>
                                            @elseif($course->type == \Lareon\Modules\Academy\App\Enums\TypeEnum::PUBLIC)
                                                <i class="tkicon fill-none stroke-blue-600 stroke-2" data-icon="lock-opened"
                                                   size="18" title="{{__('you do not have access to this course')}}"></i>
                                            @else
                                                <i class="tkicon fill-none stroke-red-600 stroke-2" data-icon="lock-closed"
                                                   size="18" title="{{__('you do not have access to this course')}}"></i>
                                            @endif
                                       </span>
                                        <div class="px-3 relative">
                                            <h3 class="!text-sm text-center mt-3 !mb-0">
                                                <a href="{{ route('courses.episodes.show', [$course, $course->episodes->first()]) }}">
                                                    {{$course->title}}
                                                </a>
                                            </h3>
                                            <hr class="my-3 border-zinc-300">
                                            <div class="text-sm flex justify-between items-center gap-1">
                                                <div class="flex justify-between items-center gap-1 text-zinc-600 stroke-zinc-600 relative z-10">
                                                    <i class="tkicon clock fill-none" size="16"></i>
                                                    <span class="mt-1">{{ convertSeconds($course->duration) }}</span>
                                                </div>
                                                <div>
                                                    <a href="{{$course->path()}}"
                                                       title="{{__('visit :title', ['title'=>$course->title])}}"
                                                       class="regular font-bold text-sm ">
                                                        {{__('visit :title',['title'=>__('course')])}}
                                                    </a>
                                                </div>
                                            </div>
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
