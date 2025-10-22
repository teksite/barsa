<x-client-layout :seo="$seo">

    <x-slot name="editAddressPage">{{route('admin.pages.edit',$page)}}</x-slot>

    <main id="page-content" class="event-page">
        <x-banner.hero :overlayer="false" :image="$page->banner" :title="$page->title" title_class="text-center" />

        {{--persons--}}
       <div class="inner-container">
           <section class="grid gap-12 lg:grid-cols-2 mt-24 mb-12">
               <div>
                   {!! $page->body !!}
               </div>
               <section>
                   <div class="p-6 rounded-lg border border-slate-200">
                       <h3>فرم ثبت نام</h3>
                      @if(isset($extra['active'][0]) && $extra['active'][0]==='activate')
                           <x-questionnaire::form-layout form="11" />
                       @else
                           <img src="/uploads/images/site/expired-event.jpg" height="600" width="500" class="w-full h-auto" alt="زمان ثبت نام به اتمام رسیده‌است" loading="lazy" decoding="sync" fetchpriority="high">
                      @endif
                   </div>
               </section>
           </section>
           @isset($extra['mentors'])
               <section class="">
                  @isset($extra['mentors']['title'])
                       <h2 class="text-center">
                           {{$extra['mentors']['title']}}
                       </h2>
                   @endisset
                  @isset($extra['mentors']['description'])
                           {!! $extra['mentors']['description'] !!}
                   @endisset
                   <hr class="my-12">
                   <div class="inner-container flex flex-wrap gap-12 mb-12 items-center justify-center">
                       @foreach($extra['mentors']['items'] ?? [] as $person)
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
           <p class="my-24 text-center">
               جهت کسب اطلاعات بیشتر با شماره تلفن 02143000090 داخلی 226 تماس حاصل فرمایید. کارشناسان ما آماده پاسخگویی به سوالات احتمالی شما و راهنمایی‌های بیشتر هستند.
           </p>

            @if(isset($extra['posts']))
           <div class="mt-24 mb-12">
               <h2>
                   همایش و سیمنارهای قبلی
               </h2>
               <ul class="grid grid-6 md:grid-cols-2 lg:grid-cols-4 items-start gap-6">
                   @foreach(\Modules\Blog\Models\Post::query()->whereIn('id' , $extra['posts'])->select(['title' ,'featured_image','slug'])->get() as $post)
                       <li class="h-full">
                            <x-box class="h-full">
                                <article class="flex flex-col h-full justify-between">
                                    <header>
                                        <figure class="text-center rounded-lg overflow-hidden">
                                        <img src="{{$post->featured_image}}" alt="{{$post->title}}" width="900" height="600" class="w-full h-auto" loading="lazy" fetchpriority="low" decoding="async">
                                            <figcaption class="mt-3 font-bold p !text-center">
                                        {{$post->title}}
                                            </figcaption>
                                        </figure>
                                    </header>
                                    <div class="text-center mt-3">
                                        <a class="link-regular regular" href="{{$post->path()}}">{{__('read more')}}</a>
                                    </div>
                                </article>
                            </x-box>
                       </li>

                   @endforeach
               </ul>

           </div>
           @endif
       </div>


    </main>


</x-client-layout>
