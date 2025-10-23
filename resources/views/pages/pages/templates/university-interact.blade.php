<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.pages.edit',$page)}}</x-slot>
    <main id="page-content" class="university-page">
        <x-banner.big :title="$page->title" :image="$page->banner" :breadcrumb="$page->breadcrumb()"/>

        <section class="inner-container md:mt-24 mb-3 md:mb-24">
          <div class="mb-12">
              {!! $page->body !!}
          </div>
            {{-- پذیرش کارآموزی دانشجویان--}}
            <section class="grid lg:grid-cols-2 gap-6 py-24" id="student">
                <div class="">
                    @isset($extra['student']['title'])
                    <h3>
                        {{$extra['student']['title']}}
                    </h3>
                    @endisset
                    {!! $extra['student']['body'] ?? ''!!}
                    <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'open-student-cv')" aria-controls="open-student-cv"
                            class="text-primary-900  hover:bg-primary-900 hover:text-white px-3 py-1 rounded-lg border border-primary-900"
                            type="button" title="ارسال درخواست پذیرش کارآموزی دانشجویان">
                        ارسال درخواست
                    </button>
                    <x-modal name="open-student-cv" focusable>
                        <div class="p-6" id="ModalCV">
                            <div class="flex justify-between item" id="">
                                <div class="flex gap-3 items-center justify-start">
                                    <img src="{{'/uploads/logo/logo.png'}}" alt="استخدام در برسا نوین رای"
                                         loading="lazy" fetchPriority="low" decoding="async" height="75" width="75">
                                    <h4 id="modalTitle" class="!mb-0">
                                        فرم پذیرش کارآموزی
                                    </h4>
                                </div>
                                <button title="{{__('close')}}" role="button" type="button" @click="show=false">
                                    <i class="tkicon cross fill-none stroke-red-700" size="18"></i>
                                </button>
                            </div>
                            <hr class="my-3">
                            <div id="modal-description" class="">
                                <x-questionnaire::form-layout form="4" />
                            </div>
                        </div>
                    </x-modal>

                </div>
                <div class="">
                    <img src="{{$extra['student']['image']}}" class="mx-auto sticky top-6"
                         alt="{{$extra['student']['title']}}" width="600" height="400" loading="lazy" fetchPriority="low" decoding="async" >
                </div>
            </section>
            {{-- آموزش سیستم ‌ساز در دروس مرتبط--}}
            <section class="grid lg:grid-cols-2 gap-6 py-24" id="course">
                <div class="">
                    @isset($extra['course']['title'])
                        <h3>
                            {{$extra['course']['title']}}
                        </h3>
                    @endisset
                    {!! $extra['course']['body'] ?? '' !!}
                </div>
                <div class="sticky top-1">
                    <img src="{{$extra['course']['image']}}" class="mx-auto sticky top-6"
                          alt="{{$extra['course']['title']}}" width="600" height="400" loading="lazy" fetchPriority="low" decoding="async" >
                </div>
            </section>
            {{-- تعریف پروژه های مشترک دانشگاهی مبتنی بر پلتفرم سیستم‌ساز--}}
            <section class="grid lg:grid-cols-2 gap-6 py-24" id="project">
                <div class="">
                    @isset($extra['project']['title'])
                        <h3>
                            {{$extra['project']['title']}}
                        </h3>
                    @endisset
                    {!! $extra['project']['body'] ?? '' !!}

                    <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'open-project-cv')"
                            aria-controls="open-student-cv" class="text-primary-900  hover:bg-primary-900 hover:text-white  px-3 py-1 rounded-lg border border-primary-900"
                            type="button" title="ارسال درخواست پذیرش کارآموزی دانشجویان">
                        ارسال درخواست
                    </button>
                    <x-modal name="open-project-cv" focusable>
                        <div class="p-6" id="ModalCV">
                            <div class="flex justify-between item" id="">
                                <div class="flex gap-3 items-center justify-start">
                                    <img src="{{'/uploads/logo/logo.png'}}" alt="استخدام در برسا نوین رای"
                                         loading="lazy" fetchPriority="low" decoding="async" height="75" width="75">
                                    <h4 id="modalTitle" class="!mb-0">
                                        فرم تعریف پروژه های مشترک دانشگاهی
                                    </h4>
                                </div>
                                <button title="{{__('close')}}" role="button" type="button" @click="show=false">
                                    <i class="tkicon cross fill-none stroke-red-700" size="18"></i>
                                </button>
                            </div>
                            <hr class="my-3">
                            <div id="modal-description" class="">
                                <x-questionnaire::form-layout form="5" />
                            </div>
                        </div>
                    </x-modal>
                </div>
                <div class="">
                    <img src="{{$extra['project']['image']}}" class="mx-auto sticky top-6"
                         alt="{{$extra['project']['title']}}" width="600" height="400" loading="lazy" fetchPriority="low" decoding="async" >
                </div>
            </section>
            {{-- حمایت مالی از پایان نامه‌های دانشجویی--}}
            <section class="grid lg:grid-cols-2 gap-6 py-24" id="finance">
                <div class="">
                    @isset($extra['finance']['title'])
                        <h3>
                            {{$extra['finance']['title']}}
                        </h3>
                    @endisset
                    {!! $extra['finance']['body'] ?? '' !!}
                    <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'open-finance-cv')"
                            aria-controls="open-student-cv" type="button"
                            class="text-primary-900  hover:bg-primary-900 hover:text-white px-3 py-1 rounded-lg border border-primary-900"
                            title="ارسال درخواست پذیرش کارآموزی دانشجویان">
                        ارسال درخواست
                    </button>
                    <x-modal name="open-finance-cv" focusable>
                        <div class="p-6" id="ModalCV">
                            <div class="flex justify-between item" id="">
                                <div class="flex gap-3 items-center justify-start">
                                    <img src="{{'/uploads/logo/logo.png'}}" alt="استخدام در برسا نوین رای"
                                         loading="lazy" fetchPriority="low" decoding="async" height="75" width="75">
                                    <h4 id="modalTitle" class="!mb-0">
                                        فرم حمایت
                                    </h4>
                                </div>
                                <button title="{{__('close')}}" role="button" type="button" @click="show=false">
                                    <i class="tkicon cross fill-none stroke-red-700" size="18"></i>
                                </button>
                            </div>
                            <hr class="my-3">
                            <div id="modal-description" class="">
                                <x-questionnaire::form-layout form="6" />
                            </div>
                        </div>
                    </x-modal>

                </div>
                <div class="">
                    <img src="{{$extra['finance']['image']}}" class="mx-auto sticky top-6"
                         alt="{{$extra['finance']['title']}}" width="600" height="400" loading="lazy" fetchPriority="low" decoding="async" >
                </div>
            </section>
        </section>
    </main>
</x-client-layout>
