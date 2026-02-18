<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.platform.pages.edit',$page)}}</x-slot>

    <main id="page-content">
        <x-banner.small :title="$page->title" :breadcrumb="$page->breadcrumb()" description="{{$page->motto}}"/>

        <div class="inner-container mt-24">
            @if($page->introduction)
                <div class="">
                    {!! $page->introduction !!}
                </div>
            @endif
            @if($page->body)
                <div class="mb-12">
                    {!! $page->body !!}
                </div>
            @endif
            @isset($extra['features'])
                <div class="grid gap-12 md:grid-cols-2 items-center py-24">

                    <div>
                        @isset($extra['features']['title'])
                            <h3>
                                {{$extra['features']['title']}}
                            </h3>
                        @endisset
                        @if(isset($extra['features']['items']))
                            <ol class="list-decimal ">
                               @foreach($extra['features']['items'] as $item)
                                    <li>
                                        {{$item}}
                                    </li>
                               @endforeach
                            </ol>
                        @endif
                    </div>
                    <div>
                        <img src="{{$extra['features']['image']}}" alt="{{$extra['features']['title']}}" class="mix-blend-multiply mx-auto"
                             width="500" height="404" loading="lazy" fetchpriority="low" decoding="async">
                    </div>
                </div>
            @endisset
        </div>
        @isset($extra['advantages'])
            {{--advantages--}}
            <x-software.list-section :items="$extra['advantages']['items'] ?? [] ">
                <x-slot:title>
                    <i class="mx-auto tkicon fill-none stroke-main_color stroke-2" data-icon="shield-check" size="48"></i>
                    @isset($extra['advantages']['title'])
                        <h2 class="text-center mt-6 mb-12">
                            {{$extra['advantages']['title']}}
                        </h2>
                    @endisset
                </x-slot:title>
                <x-slot:content>
                    {!!  $extra['advantages']['content'] ?? '' !!}
                </x-slot:content>
            </x-software.list-section>
        @endisset
        <x-faq.section :faq="$page->faq ?? []"/>
    </main>
</x-client-layout>
