<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.pages.edit',$page)}}</x-slot>
    <main id="page-content" class="event-page">
        <x-banner.big {{--:overlayer="true"--}} :image="$page->banner" :title="$page->title" title_class="text-center"/>

        {{--persons--}}
        <div class="inner-container">
            <section class="grid gap-12 lg:grid-cols-2 mt-24 mb-12">
                <div>
                    {!! $page->body !!}
                </div>
                <section>
                    <div class="p-6 rounded-lg bordering">
                        <h3>{{__('registration form')}}</h3>
                        @if(isset($extra['is_active']) && $extra['is_active']== 1)
                            <x-questionnaire::form-layout form="14" :page="$page->title"/>
                        @else
                            <img src="{{asset('/uploads/images/site/expired-event.jpg')}}" height="600" width="500"
                                 class="w-full h-auto" alt="{{__('the registration period has expired')}}"
                                 loading="lazy" decoding="sync" fetchpriority="high">
                        @endif
                    </div>
                </section>
            </section>
            @isset($extra['speakers'])
                <section class="">
                    @isset($extra['speakers']['title'])
                        <h2 class="text-center">
                            {{$extra['speakers']['title']}}
                        </h2>
                    @endisset
                    @isset($extra['speakers']['content'])
                        {!! $extra['speakers']['content'] !!}
                    @endisset
                    <hr class="my-12 border-zinc-300">
                    <div class="inner-container grid sm:grid-cols-2 {{count($extra['speakers']['items']) >=4 ? "lg:grid-cols-4" : "lg:grid-cols-3"}} gap-12 mb-12 items-center justify-center">
                        @foreach($extra['speakers']['items'] ?? [] as $item)
                            <x-box class="">
                                @if($item['image'])
                                    <img src="{{$item['image']}}" class="w-full aspect-square mb-3 mx-auto"
                                         alt="{{$item['title']}}" width="200" height="200" loading="lazy"
                                         fetchpriority="low" decoding="async">
                                @endif
                                <h3 class="text-center">
                                    {{$item['title']}}
                                </h3>
                                @if($item['content'])
                                    <div class="text-center">
                                        {!! $item['content'] !!}
                                    </div>
                                @endif
                            </x-box>
                        @endforeach

                    </div>
                </section>
            @endisset

            {{--table--}}
            @if(count($extra['table']['items']['titles'] ?? []) && count($extra['table']['items']['options']??[]))
                <section class="x-box">
                    @isset($extra['table']['title'])
                        <h2 class="text-center">
                            {{$extra['table']['title']}}
                        </h2>
                        {!! $extra['table']['content'] !!}
                    @endisset
                    <hr class="my-12 border-zinc-300">
                    <table class="min-w-full w-full colored">
                        <thead class="rounded-xl border border-slate-200 bg-slate-50">
                        @foreach($extra['table']['items']['titles'] as $title)
                            <th class="text-start p-3">
                                {{$title}}
                            </th>
                        @endforeach
                        </thead>
                        <tbody class="divide-y divide-gray-200 border text-gray-900 ">
                        @foreach($extra['table']['items']['options'] as $option)
                            <tr>
                                @foreach($option as $td)
                                    <td class="p-1  border border-slate-200">
                                        {!! $td !!}
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </section>
            @endif


            {{--panel--}}
            @if(count($extra['panel']['items']['titles'] ?? []) && count($extra['panel']['items']['options']??[]))
                <section class="x-box mt-12">
                    @isset($extra['panel']['title'])
                        <h2 class="text-center">
                            {{$extra['panel']['title']}}
                        </h2>
                        {!! $extra['panel']['content'] !!}
                    @endisset
                    <hr class="my-12 border-zinc-300">
                    <table class="min-w-full w-full colored">
                        <thead class="rounded-xl border border-slate-200 bg-slate-50">
                        @foreach($extra['panel']['items']['titles'] as $title)
                            <th class="text-start p-3">
                                {{$title}}
                            </th>
                        @endforeach
                        </thead>
                        <tbody class="divide-y divide-gray-200 border text-gray-900 ">
                        @foreach($extra['panel']['items']['options'] as $option)
                            <tr>
                                @foreach($option as $td)
                                    <td class="p-1  border border-slate-200">
                                        {!! $td !!}
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </section>
            @endif


        @isset($extra['address']['address'])
                <section class="p-6 bordering my-6 rounded-lg">
                    <h3 class="text-center">
                        {{$extra['address']['title'] ?? __('address')}}
                    </h3>
                    <p class="text-center mb-12">
                        {{$extra['address']['address']}}
                    </p>
                    @if($extra['address']['script'] && strlen(trim($extra['address']['script'])))
                        {!! $extra['address']['script'] !!}
                    @endif

                </section>
            @endisset
            <picture>
                <source media="(max-width: 720px)" width="400" height="533" srcset="{{ asset('/uploads/images/events/yalda-event-1404-400.jpg') }}">
                <source media="(max-width: 920px)" width="720" height="405" srcset="{{ asset('/uploads/images/events/yalda-event-1404-720.jpg') }}">
                <img src="{{ asset('/uploads/images/events/yalda-event-1404.jpg') }}" alt="{{ $page->title }}" width="1920" height="600" class="mx-auto my-12">
            </picture>
            @isset($extra['callback'])
                @isset($extra['callback']['title'])
                    <h2 class="text-center">
                        {{$extra['callback']['title']}}
                    </h2>
                @endisset
                @if(strlen(trim($extra['callback']['content'])))
                    <p class="my-24 text-center">
                        {{trim($extra['callback']['content'])}}
                    </p>
                @endif
            @else
                <p class="my-24 text-center">
                    جهت کسب اطلاعات بیشتر با شماره تلفن 02143000090 داخلی 226 تماس حاصل فرمایید. کارشناسان ما آماده
                    پاسخگویی
                    به سوالات احتمالی شما و راهنمایی‌های بیشتر هستند.
                </p>
            @endisset
            @if(count($extra['posts'] ?? []))
                <div class="mt-24 mb-12">
                    <x-get-models.posts :value="$extra['posts'] ?? []" :excerpt="true"/>
                </div>
            @endisset
        </div>


    </main>
</x-client-layout>
