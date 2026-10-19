<x-client-layout :seo="$seo">
    @push('headerScripts')
        <meta name="yn-tag" id="83c8aaee-6996-417a-8af3-3fef85f0d566">
    @endpush
    
    <x-slot name="editAddressPage">{{route('admin.pages.edit',$page)}}</x-slot>

    <main id="page-content" class="demo-page">
        <x-banner.big :title="$page->title" :image="$page->banner"  :breadcrumb="$page->breadcrumb()" />
        <div class="inner-container my-24 gap-12 grid xl:grid-cols-2 ">
            <div class="">
                <img src="{{'/uploads/images/pages/challenege-demo.png'}}" alt="{{$page->title}} {{__(config('app.name'))}}" width="400" height="230" class="mx-auto mb-6 w-full h-auto"  loading="lazy"  fetchPriority="high" decoding="sync">
                <div class="mb-6">
                 {!! $page->body !!}
                </div>
            </div>
            <section class="">
                <x-box class="relative !p-6">
                    <h2 class="text-center mt-6">
                        فرم درخواست دمو
                    </h2>
                    <x-questionnaire::form-layout form="2" :page="$page->title" />
                    <i class="tkicon !stroke-none !fill-zinc-300  absolute -z-10 -start-6 -top-8 hidden md:block" data-icon="circle-texture" size="67"></i>
                    <i class="tkicon !stroke-none !fill-zinc-300  absolute -z-10 -end-6 -bottom-8 hidden md:block" data-icon="circle-texture" size="67"></i>
                </x-box>
            </section>
        </div>
        <div>
            <div class="bg-zinc-900 py-12 -mb-20 md:-mb-24 lg:-mb-28">
                <div class="bg-no-repeat bg-cover bg-fixed bg-back-secondary inner-container">
                    <figure class="">
                        <figcaption class="text-center text-zinc-50 text-2xl font-bold mb-1">
                            مراحل درخواست دمو نرم افزار
                        </figcaption>
                        <img src="{{'/uploads/images/pages/demo.svg'}}" alt="{{__('request demo')}} - {{__('steps')}}" width="670" height="330" type="image/svg+xml" class="mx-auto w-11/12 h-auto" loading="lazy"  fetchPriority="low" decoding="async">
                    </figure>
                </div>
            </div>
        </div>

    </main>

</x-client-layout>
