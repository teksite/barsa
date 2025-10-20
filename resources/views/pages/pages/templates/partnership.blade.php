<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.pages.edit',$page)}}</x-slot>
    <x-banner.big :title="$page->title" :image="$page->banner" :breadcrumb="$page->breadcrumb()"/>

    <main id="page-content" class="aim-page">
        <section class="my-24 inner-container ">
            <div class="grid lg:grid-cols-2 gap-6 items-center mb-12">
               <div>
                   {!! $page->body !!}
               </div>
                <div>
                    <img src="{{$page->featured_image}}" alt="همکاری تجاری با برسا" width="450" height="300" loading="lazy"
                         decoding="async" fetchpriority="low" class="mx-auto">
                </div>
            </div>
            @if(isset($extra['content']))
                @if(isset($extra['content']['title']))
                    <h3>{{$extra['content']['title']}}</h3>
                @endif
                @if(isset($extra['content']['body']))
                    {!! $extra['content']['body'] !!}
                @endif
            @endif
        </section>
        @if(isset($extra['items']))
            <div class="my-24 inner-container ">
                @if($extra['items']['title'])
                    <h3 class="text-center">
                        {{$extra['items']['title']}}
                    </h3>
                @endif
                @if($extra['items']['description'])
                        {!! $extra['items']['description'] !!}
                @endif
                @if(isset($extra['items']['items']) && count($extra['items']['items']))
                    <ul class="mt-12">
                        @foreach($extra['items']['items'] as $item )
                            <li class="mb-12">
                                <section class="grid lg:grid-cols-2 gap-6 items-center" >
                                    <div class="{{$loop->even ?: 'order-1 lg:order-2'}}">
                                        @if(isset($item['title']))
                                            <h3>
                                                {{$item['title']}}
                                            </h3>
                                        @endif
                                        @if(isset($item['title']))
                                            <p>
                                                {!! $item['description'] !!}
                                            </p>
                                        @endif
                                        @if(isset($item['url']['address']))
                                            <a href="{{$item['url']['address']}}" target="_blank" rel="nofollow" class="link-regular">
                                                مشاهده وب سایت
                                            </a>
                                        @endif
                                    </div>
                                    <div class="{{$loop->even ?: 'order-2 lg:order-1'}}">
                                        <img src="{{$item['image']}}" alt="{{$item['title'] ?? $page->title}}" width="400" height="400" loading="lazy"
                                             decoding="async" fetchpriority="low" class="mx-auto ">
                                    </div>
                                </section>

                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endif

        <div class="inner-container p-6 rounded-2xl shadow-xl bg-gray-50">
            <h2 class="text-center">درخواست همکاری</h2>
            <p class="text-center">
                جهت درخواست همکاری تجاری با شرکت برسا نوین فرم زیر را تکمیل نمایید.
            </p>
            <hr class="my-6">
            <x-form::layout id="13" />

        </div>
    </main>


</x-client-layout>
