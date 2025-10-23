<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.platform.pages.edit',$page)}}</x-slot>

    <main id="page-content">
        <x-banner.small :title="$page->title" :breadcrumb="$page->breadcrumb()" description="{{$page->motto}}"/>

        <div class="inner-container mt-24">
            @if($page->introduction)
                <div class="mb-12">
                    {!! $page->introduction !!}
                </div>
            @endif
            @if($page->body)
                <div class="mb-12">
                    {!! $page->body !!}
                </div>
            @endif
            @isset($extra['features'])
                <div class="grid gap-12 md:grid-cols-2 items-center">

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
                        <img src="{{$extra['features']['image']}}" alt="{{$extra['features']['title']}}" class="mx-auto"
                             width="500" height="404" loading="lazy" fetchpriority="low" decoding="async">
                    </div>
                </div>
            @endisset
        </div>
        @isset($extra['advantages'])
            <section class="pb-24 pt-12 my-24 bg-zinc-100">
                <i class="mx-auto tkicon fill-none stroke-primary-600 stroke-2" data-icon="shield-check" size="48"></i>
                @isset($extra['advantages']['title'])
                    <h2 class="text-center mt-6">
                        {{$extra['advantages']['title']}}
                    </h2>
                @endisset
                {!!  $extra['advantages']['content']  ?? ''!!}
                <ul class="grid gap-6 lg:grid-cols-3 inner-container">
                    @foreach($extra['advantages']['items'] ?? [] as $advantage)
                        <li class="">
                            <x-box class="flex flex-col justify-between h-full px-6">
                                <div>
                                    <h4 class="text-center mb-6">
                                        {{$advantage['title']}}
                                    </h4>
                                    {!! $advantage['content'] ?? '' !!}
                                </div>
                                @if($advantage['image'])
                                    <img src="{{$advantage['image']}}" alt="{{$advantage['title']}}" width="500"
                                         height="120"
                                         class="mx-auto w-full bordering rounded-lg">
                                @endif

                            </x-box>
                        </li>
                    @endforeach
                </ul>

            </section>
        @endisset
        <x-faq.section :faq="$page->faq ?? []"/>
    </main>
</x-client-layout>
