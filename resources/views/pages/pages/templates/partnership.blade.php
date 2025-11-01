<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.pages.edit',$page)}}</x-slot>
    <x-banner.big :title="$page->title" :image="$page->banner" :breadcrumb="$page->breadcrumb()"/>

    <main id="page-content" class="partnership-page">
        <section class="my-24 inner-container ">
            <div class="grid lg:grid-cols-2 gap-6 items-center mb-12">
               <div>
                   {!! $page->body !!}
               </div>
                <div>
                    <img src="{{$page->featured_image}}" alt="{{$page->title}}" width="450" height="300" loading="lazy" decoding="async" fetchpriority="low" class="mx-auto">
                </div>
            </div>
            @if(isset($extra['explanation']))
                @if(isset($extra['explanation']['title']))
                    <h3>{{$extra['explanation']['title']}}</h3>
                @endif
                @if(isset($extra['explanation']['content']))
                    {!! $extra['explanation']['content'] !!}
                @endif
            @endif
        </section>
        @if(isset($extra['companies']))
            <div class="mt-24 mb-24 inner-container ">
                @if($extra['companies']['title'])
                    <i class="tkicon mx-auto stroke-main_color mb-3" data-icon="hand-shake" size="64" ></i>
                   <div class="flex items-center justify-center gap-3 mb-6">
                       <hr class="border-slate-200 w-24">
                       <h3 class="text-center mb-0 min-w-fit w-fit">
                           {{$extra['companies']['title']}}
                       </h3>
                       <hr class="border-slate-200 w-24">
                   </div>
                @endif
                @if($extra['companies']['content'])
                    {!! $extra['companies']['content'] !!}
                @endif
                @if(isset($extra['companies']['items']) && count($extra['companies']['items']))
                    <ul class="mt-12">
                        @foreach($extra['companies']['items'] as $item )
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
                                                {!! $item['content'] !!}
                                            </p>
                                        @endif

                                        @if(isset($item['link_url']))
                                            <a href="{{$item['link_url']}}" title="{{__('visit :title' ,['title'=>__('website')])}} {{$item['title'] ?? ''}}" target="_blank" rel="nofollow" class="link-regular">
                                                {{$item['link_title'] ?? __('visit :title' ,['title'=>__('website')])}}
                                            </a>
                                        @endif
                                    </div>
                                    <div class="{{$loop->even ?: 'order-2 lg:order-1'}}">
                                        <img src="{{$item['image']}}" alt="{{$item['title'] ?? $page->title}}" width="400" height="400" loading="lazy"
                                             decoding="async" fetchpriority="low" class="mx-auto mix-blend-multiply">
                                    </div>
                                </section>

                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endif
        <div class="inner-container x-box !p-6">
            <h2 class="text-center">
                {{__('request for cooperation')}}
            </h2>
            <p class="text-center">
                {{__('to request business cooperation with Barsa Novin Ray Company, please complete the form below')}}.
            </p>
            <hr class="my-6 border-slate-300">
            <x-questionnaire::form-layout form="13" :page="$page->title" />

        </div>
    </main>


</x-client-layout>
