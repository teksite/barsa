<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.platformPages.edit',$page)}}</x-slot>

    <main id="page-content">
        <!-- header -->
        <x-banner.small :title="$page->title" :breadcrumb="$page->breadcrumb()" description="{{$page->motto}}"/>

        {{--Intro--}}
        <div class="inner-container">
            {!! $page->introduction !!}
            <div class="grid gap-12 md:grid-cols-2 items-center">
                <div>
                    {!! $page->body !!}

                </div>
                <div>
                    <img src="/uploads/images/software/platform/security.gif" alt="امنیت درس یستم ساز برسا"
                         class="mx-auto">
                </div>

            </div>
        </div>
        @isset($extra['advantages'])
            <section class="pb-24 pt-12 my-24 bg-gray-50">
                <i class="mx-auto tkicon fill-none stroke-primary-600 stroke-2" data-icon="shield-check" size="48"></i>
              @isset($extra['advantages']['title'])
                    <h2 class="text-center mt-6">
                        {{$extra['advantages']['title']}}
                    </h2>
                @endisset
                @isset($extra['advantages']['description'])
                {!!  $extra['advantages']['description'] !!}
                @endisset
                <ul class="grid gap-6 lg:grid-cols-3 inner-container">
                    @foreach($extra['advantages']['items'] ?? [] as $advantage)
                        <li class="">
                            <x-box class="bg-white flex flex-col justify-between h-full">
                               <div>
                                   <h4 class="text-center">
                                       {{$advantage['title']}}
                                   </h4>
                                   {!! $advantage['description'] !!}
                               </div>
                                @if($advantage['image'])
                                    <img src="{{$advantage['image']}}" alt="{{$advantage['title']}}" width="500" height="120"
                                         class="mx-auto w-full border border-slate-200 rounded">
                                @endif

                            </x-box>
                        </li>
                    @endforeach
                </ul>

            </section>
        @endisset
        @if(isset($extra['faq']) && count($extra['faq']))
            <x-faq.section :faq="$extra['faq']"/>
        @endif
    </main>
</x-client-layout>
