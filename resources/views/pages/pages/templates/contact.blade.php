<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.pages.edit',$page)}}</x-slot>
    <main id="page-content" class="contact-page">
        <x-banner :title="$page->title" :image="$page->banner" :breadcrumb="$page->breadcrumb()"/>
        <section class="my-12">
            <div class="min-h-screen flex items-center inner-container">
                <div class="w-full grid lg:grid-cols-2 gap-6 my-3 ">
                    <div class="bg-zinc-900 dark:bg-transparent p-6  rounded-2xl border border-transparent dark:border-slate-200">
                        <div class="bg-no-repeat bg-cover h-full bg-theme-1 dark:bg-none">
                            <h2 class="text-white">
                                راه‌های ارتباطی ما و شما
                            </h2>
                            <ul class="space-y-6">
                                <li>
                                    <div class="flex gap-3 text-white p-1">
                                        <i class="tkicon marker-location !fill-blue-600 !stroke-zinc-900 p-1"
                                           size="34"></i>
                                        <div class="flex flex-col gap-1">
                                            <span class="text-xl font-bold">آدرس</span>
                                            <address>
                                            <a href="https://goo.gl/maps/NBZUyzbHLsb9h5Zd9" target="_blank"
                                               rel="noopener" title="آدرس برسا"
                                               class="hover:text-secondary-700 text-base leading-8">
                                                تهران – خیابان شیراز جنوبی – کوچه آقاعلیخانی شرقی
                                                <br>
                                                پلاک 5 واحد 2 – کد‌پستي: 1436955142
                                            </a>
                                            </address>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="flex gap-3 text-white p-1">
                                        <i class="tkicon phone !fill-blue-600 !stroke-zinc-900 p-1" size="34"></i>
                                        <div class="flex flex-col gap-1">
                                            <span class="text-xl font-bold">تلفن تماس</span>
                                            <div class="flex flex-col gap-1">
                                                <a href="tel:00982143000090" title="تلفن 43000090"
                                                   class="hover:text-secondary-700 text-base" dir="ltr">
                                                    (021) 43000090
                                                </a>
                                                <a href="tel:00982188881180" title="تلفن 88881180"
                                                   class="hover:text-secondary-700 text-base" dir="ltr">
                                                    (021) 88881180
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="flex gap-3 text-white p-1">
                                        <i class="tkicon email !fill-blue-600 !stroke-zinc-900 p-1" size="34"></i>
                                        <div class="flex flex-col gap-1">
                                            <span class="text-xl font-bold">ایمیل</span>
                                            <div class="flex items-center gap-3">
                                                <span>مدیریت</span>
                                                <a href="mailto:info@barsasoft.com" target="_blank"
                                                   title="ایمیل برسا" class="hover:text-secondary-700 text-base">
                                                    info@barsasoft.com
                                                </a>

                                            </div>
                                            <div class="flex items-center gap-3">
                                                <span>فروش</span>
                                                <a href="mailto:sales@barsasoft.com" target="_blank"
                                                   title="ایمیل برسا" class="hover:text-secondary-700 text-base">
                                                    sales@barsasoft.com
                                                </a>

                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="flex gap-3 text-white p-1">
                                        <i class="tkicon world !fill-blue-600 stroke-zinc-900 p-1" size="34"></i>
                                        <div
                                            class="flex flex-col md:flex-row md:items-center lg:items-start xl:items-center lg:flex-col xl:flex-row justify-between w-full gap-3">
                                            <span class="text-xl font-bold">شبکه‌های اجتماعی</span>
                                            <nav>
                                                <ul class="flex gap-6 text-white p-1 items-center">
                                                    <li>
                                                        <a href="https://instagram.com/barsanesh"
                                                           title="اینستاگرام برسا نوین رای">
                                                            <i class="tkicon instagram stroke-blue-500 hover:stroke-secondary-700"
                                                               size="24"></i>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="https://t.me/barsanesh"
                                                           title="تلگرام برسا نوین رای">
                                                            <i class="tkicon telegram stroke-blue-500 hover:stroke-secondary-700"
                                                               size="24"></i>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="https://my.linkedin.com/company/barsanesh"
                                                           title="لینکدین برسا نوین رای">
                                                            <i class="tkicon linkedin stroke-blue-500 hover:stroke-secondary-700"
                                                               size="24"></i>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="https://chat.whatsapp.com/DLsAej8Sm0PH0p8fTQvYbq"
                                                           title="واتساپ برسا نوین رای">
                                                            <i class="tkicon whatsapp stroke-blue-500 hover:stroke-secondary-700"
                                                               size="24"></i>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </nav>
                                        </div>

                                    </div>

                                </li>
                                <li>
                                    <iframe width="400" height="200" allowfullscreen="" loading="lazy" title="{{__('google map')}}"
                                            src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3238.0478778032384!2d51.40218834722139!3d35.74962795869563!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3f8e06edbc3f6cf1%3A0xaf62ea30e3aab092!2sBarsa%20Novin%20Ray%20Company!5e0!3m2!1sen!2sus!4v1693654180516!5m2!1sen!2sus"
                                            class="w-full aspect-2/1 rounded-xl" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="relative">
                        <x-box id="contact-form" class="h-full">
                            <h2>
                                فرم تماس با ما
                            </h2>
                            <p>
                                با استفاده از راه‌های ارتباطی گفته شده در این صفحه می‌توانید با واحد‌های مختلف شرکت
                                برسا نوین رای در تماس باشید و نقطه نظرات و پیشنهادات خود را با ما در میان بگذارید.
                            </p>
                            <x-forms.contact-form />

                        </x-box>
                        <i class="tkicon circle-texture fill-gray-300 absolute hidden md:block -z-10 -start-8 -bottom-8"
                           view-box="0 0 67 67" size="67"></i>
                        <i class="tkicon circle-texture fill-gray-300 absolute hidden md:block -z-10 -end-8 -top-6"
                           view-box="0 0 67 67" size="67"></i>
                    </div>
                </div>
            </div>
        </section>

    </main>


</x-client-layout>
