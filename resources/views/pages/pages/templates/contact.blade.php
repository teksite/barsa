<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.pages.edit',$page)}}</x-slot>
    <main id="page-content" class="contact-page">
        <x-banner.big :title="$page->title" :image="$page->banner" :breadcrumb="$page->breadcrumb()"/>
        <section class="mt-12 mb-24 inner-container">
           @if($page->body)
              <div class="mb-12">
                  {!! $page->body !!}
              </div>
           @endif
                <div class="w-full grid lg:grid-cols-2 gap-6 mt-12">
                    <div class="bg-zinc-900 p-6 rounded-2xl">
                        <div class="bg-no-repeat bg-cover h-full bg-theme-1">
                            <h2 class="text-zinc-50">
                               {{__('contact ways')}}
                            </h2>
                            <ul class="space-y-6">
                                <li>
                                    <div class="flex gap-3 text-zinc-50 p-1">
                                        <i class="tkicon fill-second_color stroke-zinc-900 p-1" data-icon="marker-location"  size="34"></i>
                                        <div class="flex flex-col gap-1">
                                            <span class="font-bold text-base">
                                                {{__('address')}}
                                            </span>
                                            <address>
                                            <a href="https://goo.gl/maps/NBZUyzbHLsb9h5Zd9" target="_blank"
                                               rel="noopener" title="{{'location'}}"
                                               class="regular-white  leading-8">
                                                تهران – خیابان شیراز جنوبی – کوچه آقاعلیخانی شرقی
                                                <br>
                                                پلاک 5 واحد 2 – کد‌پستي: 1436955142
                                            </a>
                                            </address>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="flex gap-3 text-gray-200 p-1">
                                        <i class="tkicon fill-second_color stroke-zinc-900 p-1" size="34" data-icon="phone"></i>
                                        <div class="flex flex-col gap-1">
                                            <span class="font-bold text-base">
                                                {{__('phone')}}
                                            </span>
                                            <div class="flex flex-col gap-1">
                                                <a href="tel:00982143000090" title="تلفن 43000090"
                                                   class="regular-white text-base" dir="ltr">
                                                    (021) 43000090
                                                </a>
                                                <a href="tel:00982191304846" title="تلفن 00982191304846"
                                                   class="regular-white text-base" dir="ltr">
                                                    (021) 91304846
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="flex gap-3 text-gray-200 p-1">
                                        <i class="tkicon fill-second_color stroke-zinc-900 p-1" size="34" data-icon="mail"></i>
                                        <div class="flex flex-col gap-1">
                                            <span class="text-base font-bold">
                                                {{__('email')}}
                                            </span>
                                            <div class="flex items-center gap-3">
                                                <span>مدیریت</span>
                                                <a href="mailto:info@barsasoft.com" target="_blank"
                                                   title="ایمیل برسا" class="regular-white text-base">
                                                    info@barsasoft.com
                                                </a>

                                            </div>
                                            <div class="flex items-center gap-3">
                                                <span>فروش</span>
                                                <a href="mailto:sales@barsasoft.com" target="_blank"
                                                   title="ایمیل برسا" class="regular-white text-base">
                                                    sales@barsasoft.com
                                                </a>

                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="flex gap-3 text-gray-200 p-1">
                                        <i class="tkicon fill-none stroke-second_color p-1" size="34" data-icon="world"></i>
                                        <div
                                            class="flex flex-col md:flex-row md:items-center lg:items-start xl:items-center lg:flex-col xl:flex-row justify-between w-full gap-3">
                                            <span class="text-base font-bold">شبکه‌های اجتماعی</span>
                                            <nav>
                                                <ul class="flex gap-6 text-gray-200 p-1 items-center">
                                                    <li>
                                                        <a href="https://instagram.com/barsanesh"
                                                           class="hover:bg-zinc-950 p-2 rounded-full inline-block"
                                                           title="اینستاگرام برسا نوین رای">
                                                            <i class="tkicon fill-none stroke-main_color_alt"
                                                               size="24" data-icon="instagram"></i>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="https://t.me/barsanesh"
                                                           class="hover:bg-zinc-950 p-2 rounded-full inline-block"
                                                           title="تلگرام برسا نوین رای">
                                                            <i class="tkicon fill-none stroke-main_color_alt"
                                                               size="24" data-icon="telegram"></i>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="https://my.linkedin.com/company/barsanesh"
                                                           class="hover:bg-zinc-950 p-2 rounded-full inline-block"
                                                           title="لینکدین برسا نوین رای">
                                                            <i class="tkicon fill-none stroke-main_color_alt"
                                                               size="24" data-icon="linkedin"></i>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="https://chat.whatsapp.com/DLsAej8Sm0PH0p8fTQvYbq"
                                                           class="hover:bg-zinc-950 p-2 rounded-full inline-block"
                                                           title="واتساپ برسا نوین رای">
                                                            <i class="tkicon fill-none stroke-main_color_alt"
                                                               size="24" data-icon="whatsapp"></i>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </nav>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <iframe width="400" height="200" allowfullscreen="" loading="lazy" title="{{__('google map')}}" src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3238.0478778032384!2d51.40218834722139!3d35.74962795869563!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3f8e06edbc3f6cf1%3A0xaf62ea30e3aab092!2sBarsa%20Novin%20Ray%20Company!5e0!3m2!1sen!2sus!4v1693654180516!5m2!1sen!2sus" class="w-full aspect-2/1 rounded-xl" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="relative">
                        <x-box id="contact-form" class="h-full p-6">
                            <h2>
                                فرم تماس با ما
                            </h2>
                            <p>
                                با استفاده از راه‌های ارتباطی گفته شده در این صفحه می‌توانید با واحد‌های مختلف شرکت
                                برسا نوین رای در تماس باشید و نقطه نظرات و پیشنهادات خود را با ما در میان بگذارید.
                            </p>
                            <x-questionnaire::form-layout form="1" />
                        </x-box>
                        <i class="tkicon fill-zinc-300 stroke-none absolute hidden md:block -z-10 -start-8 -bottom-8"
                          data-icon="circle-texture" size="67"></i>
                        <i class="tkicon fill-zinc-300 stroke-none absolute hidden md:block -z-10 -end-8 -top-6"
                         data-icon="circle-texture" size="67"></i>
                    </div>
                </div>
        </section>
    </main>
</x-client-layout>
