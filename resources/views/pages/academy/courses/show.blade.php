<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.courses.edit',$course)}}</x-slot>
    <main>
        <x-banner :title="$course->title" :image="compressImage('/uploads/images/courses/course-banner.jpg')"
                  :breadcrumb="$course->breadcrumb()"/>

        <section class="inner-container my-24">
            @if($course->body)
                <div class="description">
                    {!! $course->body !!}
                </div>
            @endif
        </section>
        <section class="mb-12 inner-container">
            <h2>
                {{__('chapters')}}
            </h2>
            <hr class="my-12">
            <p>
                لیست زیر شامل ویدوهای آموزشی مربوط به {{$course->title}} می باشد. با کلیک روی هر فصل ویدیوهای مروبطه
                نشان داده خواهد شد.
            </p>
            <ul class="p-3 border border-dotted border-slate-400 dark:border-slate-200 rounded">
                @foreach($course->chapters()->orderBy('order')->get() as $chapter)
                    <li class="relative" x-data="{selected:null}">
                        <button role="combobox" type="button" x-bind:aria-expanded="selected == {{$loop->index}}"
                                class="w-full p-1 flex items-center justify-between font-bold text-gray-700 dark:text-gray-300 "
                                @click="selected !== {{$loop->index}} ? selected ={{$loop->index}} : selected = null">
                            {{$chapter->title}}
                            <i class="tkicon  fill-none  stroke-gray-700 dark:stroke-gray-300"
                               :class="selected !== {{$loop->index}} ? 'angle-left' :'angle-left' "
                               size="16"></i>
                        </button>
                        <div class="relative overflow-hidden transition-all max-h-0 duration-700"
                             x-ref="container1"
                             x-bind:style="selected == {{$loop->index}}  ? 'max-height: ' + $refs.container1.scrollHeight + 'px' : ''">
                            <div class="p-3">
                                <ul class="space-y-1 text-gray-700 dark:text-gray-300" role="list">
                                    @foreach($chapter->episodes()->orderBy('order')->get()  as $episode)
                                        <li role="listitem">
                                            <x-box class="flex items-center gap-6">
                                                  <span class="border-e border-slate-200 px-3">
                                                      {{$loop->index + 1}}
                                                  </span>
                                                <div class="flex justify-between items-center w-full">
                                                    <a href="{{route('courses.episodes.show' , [$course, $episode])}}"
                                                       role="link">
                                                        {{$episode->title}}
                                                    </a>
                                                    <div class="flex items-end gap-6">
                                                        @if(!auth()->check() || ($course->type !='public' && !auth()->user()->hasCourse($course)))
                                                            <i class="tkicon lock stroke-red-700 fill-none"></i>
                                                        @endif
                                                        <a href="{{route('courses.episodes.show' , [$course, $episode])}}"
                                                           role="link">
                                                            <i class="tkicon video fill-none stroke-blue-700"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </x-box>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                    </li>
                @endforeach
            </ul>
        </section>
        <section class="mb-12 bg-zinc-900">
            <div class="bg-no-repeat bg-cover bg-fixed bg-back-primary px-6 py-12">
                <div class="inner-container grid gap-6 md:grid-cols-2 items-center">
                    <div>
                        <h2 class="text-white underline-fantasy-1">
                            {{__('the courses of :title',['title'=>config('app.name')])}}
                        </h2>
                        <p class="text-white">
                            {{__('to watch a brief video about this course, play the video')}}.
                        </p>
                    </div>
                    <div>
                        <video controls preload poster="{{toWebp('/uploads/images/courses/course-videor.jpg')}}"
                               src="https://barsa.arvanvod.ir/BjQ10D1zxd/a9e3zv3zMw/origin_2gfOc6wDm0AT24gW9ohuj7ZzJkPWzxRLmgWR2qDv.mp4">

                        </video>
                    </div>

                </div>

            </div>
        </section>


    </main>


</x-client-layout>
