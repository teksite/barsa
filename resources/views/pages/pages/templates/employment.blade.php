<x-client-layout :seo="$seo">
@php
        $benefits=[
    [
    'title'=>'ساعات کاری منعطف',
    'image'=>'/uploads/images/pages/clock-icon.png'
    ],
    [
    'title'=>'بیمه تکمیلی',
    'image'=>'/uploads/images/pages/insurance-icon.png'
    ],
    [
    'title'=>'جشن‌های تولد و مناسبتی',
    'image'=>'/uploads/images/pages/party-icon.png'
    ],
    [
    'title'=>'هدایای مناسبتی',
    'image'=>'/uploads/images/pages/gift-icon.png'
    ],
    [
    'title'=>'برنامه‌های آموزشی',
    'image'=>'/uploads/images/pages/education-icon.png'
    ],[
    'title'=>'سفر‌های گروهی',
    'image'=>'/uploads/images/pages/travel-icon.png'
    ],
    [
    'title'=>'وام دوره‌ای',
    'image'=>'/uploads/images/pages/loan-icon.png'
    ],
    [
    'title'=>'پذیرش امریه سربازی',
    'image'=>'/uploads/images/pages/soldiers-icon.png'
    ],
        ];
    @endphp
    <x-slot name="editAddressPage">{{route('admin.pages.edit',$page)}}</x-slot>

    <main id="page-content" class="aim-page">
        <section class="my-24 inner-container ">
            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                   {!! $page->body !!}
                    <div class="text-center mt-6">
                        <x-link.solid  color="white-primary" :title="__('see all :title' ,['title'=>__('opportunities')])" :text="__('see all :title' ,['title'=>__('opportunities')])" href="{{url()->current()}}#formOpp"/>

                    </div>
                </div>

                <div>
                    <img src="{{$page->featured_image}}" alt="فرصت های شغلی برسا نوین رای" width="600" height="400" loading="lazy" fetchpriority="high" decoding="sync">
                </div>
            </div>

            @if(isset($extra['items']) && count($benefits))
                <div class="my-24">
                    @isset($extra['items']['title'])
                        <h2 class="text-center">
                            {{$extra['items']['title']}}
                        </h2>
                    @endisset
                    @isset($extra['items']['description'])
                        {!! $extra['items']['description'] !!}
                    @endisset
                    <ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                        @foreach($extra['items']['items'] ?? [] as  $benefit)
                            <li>
                                <x-box class="bg-gray-100" data-aos="zoom-in"  data-aos-delay="{{100 * $loop->iteration}}" data-aos-anchor-placement="center-bottom">
                                    <figure class="text-center font-bold text-sm">
                                        <img src="{{$benefit['image']}}" alt="{{$benefit['title']}}"
                                             width="100" height="100" loading="lazy" fetchPriority="low"
                                             decoding="async" class="mb-3 mx-auto">
                                        <figcaption class="p !text-center mx-auto">
                                            {{$benefit['title']}}
                                        </figcaption>
                                    </figure>
                                </x-box>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mt-12" id="formOpp">
                <h3 class="text-center">
                    {{__('available job opportunities')}}
                </h3>
                @php($opportunities=cache()->get('jobOpportunities') ?? \Modules\Employment\Models\Opportunity::whereIn('status',['published','postpone'])->orderBy('status','DESC')->orderBy('order')->get())
                <x-opportunities.table :instance="$opportunities"/>
                <x-opportunities.accordion :instance="$opportunities"/>
               <div class="flex items-center justify-center mt-12">
                   <x-opportunities.form :instance="$opportunities"/>
               </div>

            </div>
            <hr class="my-12">
            <div class="">
                <p class="text-center">
                    در صورت داشتن هرگونه سؤال در خصوص استخدام و همکاری در برسا نوین رای می‌توانید از طریق راه‌های زیر با
                    ما در ارتباط باشید.
                </p>
                <nav class="flex flex-col md:flex-row items-center justify-center gap-6">
                    <a href="mailto:hr@barsasoft.com" class="regular flex gap-3 item justify-center p-3 rounded-lg">
                        <i class="tkicon fill-none stroke-current" data-icon="mail"></i>
                        hr@barsasoft.com
                    </a>
                    <a href="mailto:hr@barsasoft.com" class="regular flex gap-3 item justify-center p-3 rounded-lg">
                        <i class="tkicon fill-none stroke-current" data-icon="phone"></i>
                        021-43000090 (داخلی 101)
                    </a>

                </nav>

            </div>
        </section>
    </main>


</x-client-layout>
