@php
    if(!cache()->has('allCertificateGroups')){
            cache()->put('allCertificateGroups',\Lareon\Modules\Certificate\App\Models\CertificateGroup::all(),now()->addMonths(6));
        }
        if(!cache()->has('allCertificates')){
            cache()->put('allCertificates',\Lareon\Modules\Certificate\App\Models\Certificate::all(),now()->addMonths(6));
        }
            $certificationGroups =cache()->get('allCertificateGroups');
            $certifications =cache()->get('allCertificates');
@endphp
<x-client-layout :seo="$seo">

    <x-slot name="editAddressPage">{{route('admin.pages.edit',$page)}}</x-slot>

    <main id="page-content" class="certificates-page">
        <x-banner.big :title="$page->title" :image="$page->banner" :breadcrumb="$page->breadcrumb()"/>
        <div class="inner-container mt-24 mb-24">
            <div class="mb-12">
                {!! $page->body !!}
            </div>
            @if($certificationGroups->count())
                <div class="relative bg-zinc-50">
                    <ul class="flex flex-wrap gap-3 justify-start items-center bordering p-3 mb-6 rounded-xl">
                        <li>
                            <button type="button" role="button" data-value="all" title="{{__('show all')}}"
                                    class="filter-data px-3 py-1 rounded-lg bg-main_color_alt text-zinc-50">
                                {{__('all')}}
                            </button>
                        </li>
                        @foreach($certificationGroups as $group)
                            <li>
                                <button type="button" role="tab" data-value="{{$group->title}}" title="{{__('show')}} {{$group->title}}"
                                        class="filter-data px-3 py-1 rounded-lg bordering">
                                    {{$group->title}}
                                </button>
                            </li>
                        @endforeach
                    </ul>
                    <i class="tkicon !fill-zinc-300 !stroke-none absolute -z-10 -end-4 -bottom-6 hidden md:block " data-icon="circle-texture" size="50"></i>
                    <i class="tkicon !fill-zinc-300 !stroke-none absolute -z-10 -start-4 -top-6 hidden md:block " data-icon="circle-texture" size="50"></i>

                </div>
                <hr class="my-12 border-zinc-600">
                @if($certifications->count())
                    <section aria-labelledby="certification-list">
                        <ul class="grid gap-12 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 mb-12">
                            @foreach($certifications as $certification)
                                <li data-for="{{$certification->group->title}}" aria-labelledby="cert-{{ $certification->id }}" class="filter-item transition-all duration-300">
                                    <x-box x-data="" class="!p-0 sample-item overflow-hidden cursor-pointer relative h-full"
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
                                        <span class="absolute top-2 end-2 p-1 bg-slate-200/80 rounded-full">
                                            <i class="tkicon fill-none stroke-main_color" data-icon="eye" size="16"></i>
                                        </span>

                                        <div class="px-1 px-2">
                                           <button type="button" role="button"  class="w-full text-sm title text-gray-900 flex items-center justify-between py-1 px-3" aria-controls="certificate-popup">
                                                <span class="text-start">
                                                    {{$certification->title}}
                                                </span>
                                           </button>
                                       </div>
                                    </x-box>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            @endif
        </div>
        <x-modal name="open-certification" focusable x-data="" >
            <section class=" max-h-[90svh] overflow-y-auto" id="modalInnerEl" aria-labelledby="modal-title">
                <div class="px-3 py-0.5 flex justify-between items-center item" id="">
                    <img src="/uploads/logo/logo.png" alt="{{__('logo')}} {{config('app.name')}}" width="50" height="50" id="modal-logo">
                    <h4 id="modal-title" class="!mb-0 mx-auto"></h4>
                    <div id="modal-description" class=""></div>
                </div>
                <div id="modal-images">
                    <!-- Swiper -->
                        <div id="modal-body" class=""></div>
                </div>
            </section>

        </x-modal>



    </main>


</x-client-layout>

