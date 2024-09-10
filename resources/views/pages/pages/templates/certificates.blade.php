@php
    use Modules\Certificate\Models\Certificate;use Modules\Certificate\Models\CertificateGroup;if(!cache()->has('allCertificateGroups')){
        cache()->put('allCertificateGroups',CertificateGroup::all(),now()->addMonths(6));
    }
    if(!cache()->has('allCertificates')){
        cache()->put('allCertificates',Certificate::all(),now()->addMonths(6));
    }
        $certificationGroups =cache()->get('allCertificateGroups');
        $certifications =cache()->get('allCertificates');
@endphp
<x-client-layout :seo="$seo">

    <x-slot name="editAddressPage">{{route('admin.pages.edit',$page)}}</x-slot>

    <main id="page-content" class="aim-page">

        <x-banner :title="$page->title" :image="$page->banner" :breadcrumb="$page->breadcrumb()"/>

        <div class="inner-container my-24">
            <div class="mb-12">
                <p>
                    ما در
                    <a href="/about-barsa" title="مشاهده توضیحات درباره برسا نوین رای"> برسا نوین رای </a>
                    ، با افتخار تقدیرنامه‌ها و افتخارات متعددی را دریافت کرده‌ایم که نشان‌دهنده
                    عملکرد برتر و کیفیت بالای محصولات و خدمات ما است. این تقدیرنامه‌ها به ما انگیزه می‌دهند تا در ارائه
                    خدمات و محصولات خود به مراتب بهتر عمل کنیم و به نیازهای مشتریان پاسخگو باشیم. تقدیرنامه‌ها و
                    افتخارات ما نشان‌دهنده تعهد ما به کیفیت، نوآوری و رضایت مشتریان است.
                </p>
                <p>
                    محصولات و خدمات ارائه شده توسط برسا نوین رای، با تایید مجوزهای معتبر و اخذ شده، از ثبات و کیفیت
                    بالایی برخوردارند. مجوزهایی که ما از مراجع معتبر دریافت کرده‌ایم، تضمین می‌کنند که محصولات و خدمات
                    ما با استانداردهای لازم مطابقت دارند و از نظر قانونی تایید شده‌اند. این مجوزها نشان‌دهنده تعهد ما به
                    ارائه محصولات با کیفیت و خدماتی کامل به مشتریان محترم می‌باشند.
                </p>
            </div>
            @if($certificationGroups->count())
                <div class="relative bg-slate-100 dark:bg-slate-900">
                    <ul class="flex flex-wrap gap-6 justify-start items-center border border-gray-200 p-3 mb-6 rounded">
                        <li>
                            <button type="button" role="button" data-value="all" title="{{__('show all')}}"
                                    class="filter-data px-3 py-1 rounded-lg text-black dark:text-gray-200 active bg-blue-700">
                                {{__('all')}}
                            </button>
                        </li>
                        @foreach($certificationGroups as $group)
                            <li>
                                <button type="button" role="tab" data-value="{{$group->title}}"
                                        title="{{__('show')}} {{$group->title}}"
                                        class="filter-data px-3 py-1 rounded-lg border border-slate-200 text-gray-700 dark:text-gray-200">
                                    {{$group->title}}
                                </button>
                            </li>
                        @endforeach
                    </ul>
                    <i class="tkicon circle-texture fill-gray-300  absolute -z-10 -end-6 -bottom-8" view-box="0 0 67 67" Fdsize="67"></i>

                </div>
                <hr class="my-12">
                @if($certifications->count())
                    <section aria-labelledby="certification-list">
                    <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 mb-12">
                        @foreach($certifications as $certification)
                            <li data-aos="zoom-in" data-for="{{$certification->group->title}}" aria-labelledby="cert-{{ $certification->id }}" class="filter-item transition-all duration-300">
                                <x-box x-data="" class="!p-0 sample-item overflow-hidden cursor-pointer h-full"
                                       x-on:click.prevent="$dispatch('open-modal', 'open-certification')"
                                       target="{{$certification->id}}">
                                    <div class="w-full aspect-3/2 overflow-hidden">
                                        <img src="{{$certification->featured_image}}" alt="{{$certification->title}}"
                                             width="150" height="100" class="w-full" loading="lazy" fetchpriority="auto" decoding="async">
                                    </div>
                                    @if($certification->body)
                                        <div class="hidden">
                                            <p>
                                                {!! $certification->body !!}
                                            </p>
                                        </div>
                                    @endif
                                    <button type="button" role="button"  class="w-full title link-regular flex items-center justify-between py-1 px-3" aria-controls="certificate-popup">
                                         <span>
                                             {{$certification->title}}
                                         </span>
                                        <i class="tkicon eye" size="16"></i>
                                    </button>
                                </x-box>
                            </li>
                        @endforeach
                    </ul>
                    </section>
                @endif
            @endif
        </div>
        <x-modal name="open-certification" focusable x-data="" >
            <section class="" id="modalInnerEl" aria-labelledby="modal-title">
                <div class="p-3 flex justify-between item" id="">
                    <img src="/uploads/logo/logo.png" alt="{{__('logo')}} {{config('app.name')}}" width="50" height="50"
                         id="modal-logo">
                    <h4 id="modal-title" class="!mb-0 mx-auto"></h4>
                    <div id="modal-description" class=""></div>
                    <button title="{{__('close')}}" role="button" type="button" @click="show=false">
                        <i class="tkicon cross fill-none stroke-red-700" size="18"></i>
                    </button>
                </div>
                <hr class="my-1">

                <div id="modal-images">
                    <!-- Swiper -->
                    <div class="swiper sampleGallery" id="sampleSwiperSliderEl">
                        <div id="modal-body" class=""></div>
                    </div>
                </div>
            </section>

        </x-modal>


    </main>


</x-client-layout>

