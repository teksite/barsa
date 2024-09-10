<x-client-layout :seo="$seo">

    <x-slot name="editAddressPage">{{route('admin.pages.edit',$page)}}</x-slot>

    <main id="page-content" class="event-page">
        <x-banner :image="$page->banner" />

        {{--persons--}}
       <div class="inner-container">
           <section class="grid gap-12 lg:grid-cols-2 mt-24 mb-12">
               <div>
                   {!! $page->body !!}
               </div>
               <section>
                   <div class="p-6 rounded-lg border border-slate-200">
                       <h3>فرم ثبت نام</h3>
                      @if($extra['activation'][0]==='yes')
                           <x-forms.event-form id="3" title="{{$page->title}}"/>
                       @else
                           <img src="/uploads/images/site/expired-event.jpg" height="600" width="500" class="w-full h-auto" alt="زمان ثبت نام به اتمام رسیده‌است" loading="lazy" decoding="sync" fetchpriority="high">
                      @endif
                   </div>
               </section>
           </section>
           @isset($extra['persons'])
               <section class="">
                   <h2 class="text-center">
                       {{__('presenters')}}
                   </h2>
                   <hr class="my-12">
                   <div class="flex flex-wrap gap-12 mb-12 items-center justify-center">
                       @foreach($extra['persons'] as $person)
                           <x-box class="w-11/12 md:w-1/2 lg:w-1/3">
                               @if($person['image'])
                                   <img src="{{$person['image']}}" class="w-full aspect-square mb-3 mx-auto"  alt="{{$person['title']}}" width="200" height="200" loading="lazy" fetchpriority="low" decoding="async">
                               @endif
                               <h3 class="text-center">
                                   {{$person['title']}}
                               </h3>
                               @if($person['description'])
                                   {!! $person['description'] !!}
                               @endif
                           </x-box>
                       @endforeach

                   </div>
               </section>
           @endisset

           {{--table--}}
           @if(isset($extra['table']['titles'] , $extra['table']['options']) && count($extra['table']['titles']) && count($extra['table']['options']))
               <section class="">
                   <h2 class="text-center">
                       {{__('presenters')}}
                   </h2>
                   <hr class="my-12">
                   <table class="w-full">
                       <thead>
                       @foreach($extra['table']['titles'] as $title)
                           <th class="text-start">
                               {{$title}}
                           </th>
                       @endforeach
                       </thead>
                       <thead>
                       @foreach($extra['table']['options'] as $option)
                           <tr>
                               @foreach($option as $td)
                                   <td>
                                       {!! $td !!}
                                   </td>
                               @endforeach
                           </tr>
                       @endforeach
                       </thead>
                   </table>
               </section>
           @endif
           <p>
               جهت کسب اطلاعات بیشتر با شماره تلفن 02143000090 داخلی 226 تماس حاصل فرمایید. کارشناسان ما آماده پاسخگویی به سوالات احتمالی شما و راهنمایی‌های بیشتر هستند.
           </p>
       </div>

    </main>


</x-client-layout>
