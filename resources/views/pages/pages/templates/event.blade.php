<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.pages.edit',$page)}}</x-slot>
    <main id="page-content" class="event-page">
        <x-banner.hero :overlayer="false" :image="$page->banner" :title="$page->title" title_class="text-center"/>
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
                            <x-questionnaire::form-layout form="11" :page="$page->title" />
                        @else
{{--                            <img src="/uploads/images/site/expired-event.jpg" height="600" width="500"--}}
{{--                                 class="w-full h-auto" alt="{{__('the registration period has expired')}}"--}}
{{--                                 loading="lazy" decoding="sync" fetchpriority="high">--}}
                        @endif

                        <div class="evand-widget evand-widget-event-registration" data-event-slug="یلدای-سیستم-سازی" data-setting=""><script>(function(){if(!document.getElementById('evand-widget-event-registration')){var t=document.createElement("script");t.type="text/javascript";t.async=!0;t.src=("https:"==document.location.protocol?"https://":"http://")+"widgets.evand.com/event-registration.js?load=1";t.setAttribute('id','evand-widget-event-registration');var e=document.getElementsByTagName("script")[0];e.parentNode.insertBefore(t,e);}})();</script></div>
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
                    <div class="inner-container flex flex-wrap gap-12 mb-12 items-center justify-center">
                        @foreach($extra['speakers']['items'] ?? [] as $item)
                            <x-box class="w-11/12 md:w-1/2 lg:w-1/3">
                                @if($item['image'])
                                    <img src="{{$item['image']}}" class="w-full aspect-square mb-3 mx-auto"
                                         alt="{{$item['title']}}" width="200" height="200" loading="lazy"
                                         fetchpriority="low" decoding="async">
                                @endif
                                <h3 class="text-center">
                                    {{$item['title']}}
                                </h3>
                                @if($item['content'])
                                    {!! $item['content'] !!}
                                @endif
                            </x-box>
                        @endforeach

                    </div>
                </section>
            @endisset
            {{--table--}}
            @if(count($extra['table']['items']['titles'] ?? []) && count($extra['table']['items']['options']??[]))
                <section class="">
                    @isset($extra['table']['title'])
                        <h2 class="text-center">
                            {{$extra['table']['title']}}
                        </h2>
                        {!! $extra['table']['content'] !!}
                    @endisset
                    <hr class="my-12 border-zinc-300">
                    <table class="min-w-full w-full">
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
            <p class="my-24 text-center">
                جهت کسب اطلاعات بیشتر با شماره تلفن 02143000090 داخلی 226 تماس حاصل فرمایید. کارشناسان ما آماده پاسخگویی
                به سوالات احتمالی شما و راهنمایی‌های بیشتر هستند.
            </p>
            @if(count($extra['posts'] ?? []))
                <div class="mt-24 mb-12">
                    <x-get-models.posts :value="$extra['posts'] ?? []"/>
                </div>
            @endisset
        </div>


    </main>
</x-client-layout>
