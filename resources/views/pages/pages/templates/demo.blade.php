<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.pages.edit',$page)}}</x-slot>

    <main id="page-content" class="demo-page">
        <x-banner.big :title="$page->title" :image="$page->banner"  :breadcrumb="[__('request demo')=>'']" />
        <div class="inner-container my-24 gap-12 grid xl:grid-cols-2 ">
            <div class="">
                <img src="{{'/uploads/images/pages/challenege-demo.png'}}" alt="درخوات دمو برسا نوین رای" width="400" height="230" class="mx-auto mb-6 w-full h-auto"  loading="lazy"  fetchPriority="high" decoding="sync">
                <div class="mb-6">
                 {!! $page->body !!}
                </div>
            </div>
            <section class="">
                <x-box class="relative !p-6">
                    <h2 class="text-center mt-6">
                        فرم درخواست دمو
                    </h2>
                    <x-form::layout id="2" />
                    <i class="tkicon stroke-none fill-gray-200  absolute -z-10 -start-6 -top-8 hidden md:block" data-icon="circle-texture" size="67"></i>
                    <i class="tkicon stroke-none fill-gray-200  absolute -z-10 -end-6 -bottom-8 hidden md:block" data-icon="circle-texture" size="67"></i>
                </x-box>
            </section>
        </div>
        <div>
            <div class="bg-zinc-900 py-12 -mb-20 md:-mb-24 lg:-mb-28">
                <div class="bg-no-repeat bg-cover bg-fixed bg-back-secondary inner-container">
                    <figure class="">
                        <figcaption class="text-center text-gray-200 text-2xl font-bold mb-1">
                            مراحل درخواست دمو نرم افزار
                        </figcaption>
                        <img src="{{'/uploads/images/pages/demo.svg'}}" alt="درخواست دمو نرم افزار" width="670" height="330" type="image/svg+xml" class="mx-auto w-11/12 h-auto" loading="lazy"  fetchPriority="low" decoding="async">
                    </figure>
                </div>
            </div>
        </div>

    </main>

</x-client-layout>
