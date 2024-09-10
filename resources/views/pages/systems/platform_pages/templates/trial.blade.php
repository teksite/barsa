<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.platforms.platformPages.edit',$page)}}</x-slot>

    <main id="page-content">

        {{--Header--}}
        <header class="relative z-0  mx-auto">
            <div class="bg-no-repeat bg-center bg-cover bg-theme-5">
                <div class="mx-auto w-11/12">
                    <div class="flex flex-col items-center justify-center  min-h-screen-1/2 gap-6">
                        <h1 class="text-primary-950 dark:text-white text-center text-3xl md:text-5xl xl:text-7xl text-bold lg:w-1/2 lg:mx-auto">
                           {{$page->title}}
                        </h1>
                        <p class="text-gray-700 text-lg text-center">
                            اولین پلتفرم ایجاد کننده سیستم‌های اطلاعاتی و اداری بر پایه
                            <span class="text-secondary-600 font-bold">
                                LOW CODE BPMS
                            </span>
                        </p>
                        <div class="flex items-center justify-center gap-3">
                            <a href="/demo-request"
                               class="bg-primary-950 text-white px-6 py-2 rounded-full hover:bg-primary-900">
                                {{__('request demo')}}
                            </a>
                            <a href="/contact-us" class="bg-gray-200 px-6 py-2 rounded-full hover:bg-gray-300">
                                تماس با ما
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </header>
        <section class="md:mt-24 mb-24">
            <div class="grid xl:grid-cols-2 gap-6 items-center inner-container">
                <div class="">
                    <p>
                        سیستم ساز پلتفرمی جامع است که می‌توان با آن انواع سیستم‌های اطلاعاتی و سازمانی را با کمترین میزان
                        کد‌نویسی تولید و توسعه داد. این پلتفرم مناسب سازمانهایی است که در صدد طراحی فرآیندهای سازمانی
                        خود به‌صورت مستقل، و‌یا افرادی که به طراحی فرآیند‌های سازمانی علاقه‌مند هستند.
                    </p>
                    <div class="mt-6">
                        <x-links.link-hollow :text="__('download trial version')" :title="__('download trial version')"
                                             icon="download" size="12" :href="URL::temporarySignedRoute('downloads.get',now()->addDay() ,['fielname'=>'systemsaz'])"/>
                    </div>
                </div>
                <div class="">
                    <img src="/uploads/images/software/platform/demo-trial.gif"
                         alt="نسخه آزمایشی سیستم ساز برسا نوین رای" width="600" height="380" class="w-full h-auto mx-auto" loading="lazy" fetchpriority="high" decoding="sync">
                </div>
            </div>
        </section>
   {{--     <section class="mb-24 bg-zinc-900">
            <div class="py-24 bg-no-repeat bg-cover bg-fixed bg-theme-1">
                <div class="inner-container">
                    <h2 class="text-center text-white">
                        ویژگی‌های سیستم ساز برسا
                    </h2>
                    <hr class="my-6 border-slate-200 w-1/2 mx-auto">
                        <div class="flex items-center min-h-screen-1/2">
                            <div class="grid gap-12 md:grid-cols-2 items-center">
                                <img src="/uploads/images/software/platform/united-echo-system.png"
                                     alt="اکو سیسستم یکپارچه سیستم ساز" width="1200" height="600" class="w-full"
                                     loading="lazy"
                                     fetchPriority="low" decoding="async" data-aos="fade-left">
                                <div data-aos="fade-right">
                                    <h3 class="text-white text-3xl">
                                        طراحی سیستم ها بر پایه اکوسیستم یکپارچه
                                    </h3>
                                    <p class="p-dark">
                                        سیستم ساز برسا محیطی یکپارچه و هماهنگ را برای تولید نرم افزارهای سازمانی محیا
                                        کرده‌است. همچنین تمام نرم افزارهای برسا نیز بر پایه این ویژگی توسعه داده شده اند.
                                    </p>.
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center min-h-screen-1/2">
                            <div class="grid gap-12 md:grid-cols-2 items-center">
                                <div data-aos="fade-left">
                                    <h3 class="text-white text-3xl">
                                        توسعه با کمترین میزان کد نویسی
                                    </h3>
                                    <p class="p-dark">
                                        تولید و توسعه نرم افزراهای سیستم ساز بصورت low code از ویژگی های سیستم ساز است.
                                        همچنین خود سیستم ساز را می توان با این ویژگی توسعه داد.
                                    </p>
                                </div>
                                <img src="/uploads/images/software/platform/low-code.png"
                                     alt="توسعه با کمترین میزان کد نویسی" width="600" height="600" class="w-full"
                                     loading="lazy" data-aos="fade-right"
                                     fetchPriority="low" decoding="async">
                            </div>
                        </div>
                        <div class="flex items-center min-h-screen-1/2">
                            <div class="grid gap-12 md:grid-cols-2 items-center">
                                <img src="/uploads/images/software/platform/secure.png"
                                     alt="امنیت سیستم ساز" width="600" height="600" class="w-full" loading="lazy"
                                     fetchPriority="low" decoding="async" data-aos="fade-left">
                                <div data-aos="fade-right">
                                    <h3 class="text-white text-3xl">
                                        امنیت سیستم ساز
                                    </h3>
                                    <p class="p-dark">
                                        سیستم ساز برسا با استفاده از چندین لایه امنیتی در سطوح مختلف مانند احراز هویت،
                                        سطوح دسترسی، ورود اطلاعات، پردازش اطلاعات و ارسال داده‌ها اکوسیستمی امن ایجاد
                                        کرده است.
                                    </p>
                                </div>
                            </div>
                        </div>
                </div>
            </div>
        </section>--}}
        <section class="inner-container mb-24">
            <h2 class="">
                تفاوت نسخه رسمی با نسخه ازمایشی سیستم ساز
            </h2>
            <p class="">
                نسخه آزمایشی سیستم‌ ساز برسا، با هدف آشنایی متخصصین حوزه فرآیند و ساخت سیستم، با امکانات
                اصلی و کلیدی پلتفرم سیستم‌ساز می‌باشد. اما سیستم‌ساز برسا یک پلتفرم جامع در حوزه
                پیاده‌سازی سیستم‌های اطلاعاتی فرآیندگرا هست که دارای اجزا و بخش‌های متعدد و متفاوتی است.
                اما باید توجه داشته باشید تمامی این اجزا در نسخه آزمایشی سیستم ساز ارائه نشده است.
            </p>
            <table class="rounded-lg overflow-hidden my-12 mx-auto mb-12">
                <thead>
                <tr>
                    <th class="px-6 py-3 border-b border-slate-200">
                        امکانات
                    </th>
                    <th class="px-6 py-3 text-white bg-slate-500 border-b border-slate-200">نسخه آزمایشی سیستم
                        ساز
                    </th>
                    <th class="px-6 py-3 text-white bg-orange-500 border-b border-slate-200">نسخه رسمی سیستم
                        ساز
                    </th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td class="border-b border-slate-200 p-3">فرمساز بدون محدودیت در طراحی فرم و
                        فیلد
                    </td>
                    <td class="bg-slate-500 border-b border-slate-200 p-3 text-gray-50 text-center"><i stroke-width="4"
                                                                                                       class="tkicon tick fill-none stroke-current p-1 inline-flex items-center justify-center rounded-full"></i>
                    </td>
                    <td class="bg-orange-500 border-b border-slate-200 p-3 text-gray-50 text-center"><i stroke-width="4"
                                                                                                        class="tkicon tick fill-none stroke-current p-1 inline-flex items-center justify-center rounded-full"></i>
                    </td>
                </tr>
                <tr>
                    <td class="border-b border-slate-200 p-3">فرآیندساز (BPMN2) بدون محدودیت</td>
                    <td class="bg-slate-500 border-b border-slate-200 p-3 text-gray-50 text-center"><i stroke-width="4"
                                                                                                       class="tkicon tick fill-none stroke-current p-1 inline-flex items-center justify-center rounded-full"></i>
                    </td>
                    <td class="bg-orange-500 border-b border-slate-200 p-3 text-gray-50 text-center"><i stroke-width="4"
                                                                                                        class="tkicon tick fill-none stroke-current p-1 inline-flex items-center justify-center rounded-full"></i>
                    </td>
                </tr>
                <tr>
                    <td class="border-b border-slate-200 p-3">گزارش ساز بدون محدودیت</td>
                    <td class="bg-slate-500 border-b border-slate-200 p-3 text-gray-50 text-center"><i stroke-width="4"
                                                                                                       class="tkicon tick fill-none stroke-current p-1 inline-flex items-center justify-center rounded-full"></i>
                    </td>
                    <td class="bg-orange-500 border-b border-slate-200 p-3 text-gray-50 text-center"><i stroke-width="4"
                                                                                                        class="tkicon tick fill-none stroke-current p-1 inline-flex items-center justify-center rounded-full"></i>
                    </td>
                </tr>
                <tr>
                    <td class="border-b border-slate-200 p-3">
                        امکان برنامه‌نویسی (C#.Net, JavaScript, TSQL)
                    </td>
                    <td class="bg-slate-500 border-b border-slate-200 p-3 text-gray-50 text-center"><i stroke-width="4"
                                                                                                       class="tkicon tick fill-none stroke-current p-1 inline-flex items-center justify-center rounded-full"></i>
                    </td>
                    <td class="bg-orange-500 border-b border-slate-200 p-3 text-gray-50 text-center"><i
                            stroke-width="4"
                            class="tkicon tick fill-none stroke-current p-1 inline-flex items-center justify-center rounded-full"></i>
                    </td>
                </tr>
                <tr>
                    <td class="border-b border-slate-200 p-3">وب سرویس و API</td>
                    <td class="bg-slate-500 border-b border-slate-200 p-3 text-gray-50 text-center"><i
                            stroke-width="4"
                            class="tkicon tick fill-none stroke-current p-1 inline-flex items-center justify-center rounded-full"></i>
                    </td>
                    <td class="bg-orange-500 border-b border-slate-200 p-3 text-gray-50 text-center"><i
                            stroke-width="4"
                            class="tkicon tick fill-none stroke-current p-1 inline-flex items-center justify-center rounded-full"></i>
                    </td>
                </tr>
                <tr>
                    <td class="border-b border-slate-200 p-3">امکان اجرای تحت ویندوز</td>
                    <td class="bg-slate-500 border-b border-slate-200 p-3 text-gray-50 text-center"><i
                            stroke-width="4"
                            class="tkicon tick fill-none stroke-current p-1 inline-flex items-center justify-center rounded-full"></i>
                    </td>
                    <td class="bg-orange-500 border-b border-slate-200 p-3 text-gray-50 text-center"><i
                            stroke-width="4"
                            class="tkicon tick fill-none stroke-current p-1 inline-flex items-center justify-center rounded-full"></i>
                    </td>
                </tr>
                <tr>
                    <td class="border-b border-slate-200 p-3">گزارشات BAM</td>
                    <td class="bg-slate-500 border-b border-slate-200 p-3 text-gray-50 text-center"><i
                            stroke-width="4"
                            class="tkicon tick fill-none stroke-current p-1 inline-flex items-center justify-center rounded-full"></i>
                    </td>
                    <td class="bg-orange-500 border-b border-slate-200 p-3 text-gray-50 text-center"><i
                            stroke-width="4"
                            class="tkicon tick fill-none stroke-current p-1 inline-flex items-center justify-center rounded-full"></i>
                    </td>
                </tr>
                <tr>
                    <td class="border-b border-slate-200 p-3">فیلم‌های آموزشی</td>
                    <td class="bg-slate-500 border-b border-slate-200 p-3 text-gray-50 text-center"><i
                            stroke-width="4"
                            class="tkicon tick fill-none stroke-current p-1 inline-flex items-center justify-center rounded-full"></i>
                    </td>
                    <td class="bg-orange-500 border-b border-slate-200 p-3 text-gray-50 text-center"><i
                            stroke-width="4"
                            class="tkicon tick fill-none stroke-current p-1 inline-flex items-center justify-center rounded-full"></i>
                    </td>
                </tr>
                <tr>
                    <td class="border-b border-slate-200 p-3">امکان ورود (Import) سیستم و فرآیند به
                        دیتابیس
                    </td>
                    <td class="bg-slate-500 border-b border-slate-200 p-3 text-gray-50 text-center"><i
                            stroke-width="4"
                            class="tkicon tick fill-none stroke-current p-1 inline-flex items-center justify-center rounded-full"></i>
                    </td>
                    <td class="bg-orange-500 border-b border-slate-200 p-3 text-gray-50 text-center"><i
                            stroke-width="4"
                            class="tkicon tick fill-none stroke-current p-1 inline-flex items-center justify-center rounded-full"></i>
                    </td>
                </tr>
                <tr>
                    <td class="border-b border-slate-200 p-3">تعریف اطلاعات پایه کاربران و ساختار
                        سازمانی (بدون محدودیت)
                    </td>
                    <td class="bg-slate-500 border-b border-slate-200 p-3 text-gray-50 text-center"><i
                            stroke-width="4"
                            class="tkicon tick fill-none stroke-current p-1 inline-flex items-center justify-center rounded-full"></i>
                    </td>
                    <td class="bg-orange-500 border-b border-slate-200 p-3 text-gray-50 text-center"><i
                            stroke-width="4"
                            class="tkicon tick fill-none stroke-current p-1 inline-flex items-center justify-center rounded-full"></i>
                    </td>
                </tr>
                <tr>
                    <td class="border-b border-slate-200 p-3">امکان صدور (Export) سیستم و فرآیند
                    </td>
                    <td class="bg-slate-500 border-b border-slate-200 p-3 text-gray-50 text-center"><i
                            stroke-width="4"
                            class="tkicon cross fill-none stroke-current p-1 inline-flex items-center justify-center rounded-full"></i>
                    </td>
                    <td class="bg-orange-500 border-b border-slate-200 p-3 text-gray-50 text-center"><i
                            stroke-width="4"
                            class="tkicon tick fill-none stroke-current p-1 inline-flex items-center justify-center rounded-full"></i>
                    </td>

                </tr>
                <tr>
                    <td class="border-b border-slate-200 p-3">نسخه اجرای تحت وب (نسخه Cross
                        Browser)
                    </td>
                    <td class="bg-slate-500 border-b border-slate-200 p-3 text-gray-50 text-center"><i
                            stroke-width="4"
                            class="tkicon cross fill-none stroke-current p-1 inline-flex items-center justify-center rounded-full"></i>
                    </td>
                    <td class="bg-orange-500 border-b border-slate-200 p-3 text-gray-50 text-center"><i
                            stroke-width="4"
                            class="tkicon tick fill-none stroke-current p-1 inline-flex items-center justify-center rounded-full"></i>
                    </td>

                </tr>
                <tr>
                    <td class="border-b border-slate-200 p-3">تعداد کاربران استفاده‌کننده همزمان
                    </td>
                    <td class="bg-slate-500 border-b border-slate-200 p-3 text-gray-50 text-center">5</td>
                    <td class="bg-orange-500 border-b border-slate-200 p-3 text-gray-50 text-center">نامحدود</td>
                </tr>
                <tr>
                    <td class="border-b border-slate-200 p-3">مدت زمان اعتبار مجوز</td>
                    <td class="bg-slate-500 border-b border-slate-200 p-3 text-gray-50 text-center">سه ماه</td>
                    <td class="bg-orange-500 border-b border-slate-200 p-3 text-gray-50 text-center">نامحدود</td>
                </tr>

                </tbody>
            </table>
            <search class="grid md:grid-cols-2 gap-6 items-center py-24">
                <div>
                    <h2>
                        پیش‌نیاز‌های نصب سیستم ساز
                    </h2>
                    <ul class="list-disc list-inside">
                        <li>
                            windows 8 به بالا
                        </li>
                        <li>
                            حداقل یک گیگابایت فضای ذخیره سازی
                        </li>
                        <li>
                            SQL Server 2019 به بالا
                        </li>
                        <li>
                            اتصال به اینترنت (در زمان نصب)
                        </li>
                    </ul>
                    <x-links.link-solid :text="__('download trial version')" class="my-12" title="دانلود سیستم ساز"
                                        icon="download" size="12"
                                        :href="URL::temporarySignedRoute('downloads.get',now()->addDay() ,['fielname'=>'systemsaz'])"/>
                </div>
                <div>
                    <img src="/uploads/images/software/platform/requirements.png" alt="پیش‌نیاز‌های نصب سیستم ساز"
                         decoding="async" loading="lazy" fetchpriority="low" class="mx-auto">
                </div>
            </search>

        </section>
        <section class="mb-24 inner-container">
            <h2>
                آموزش مقدماتی سیستم ساز
            </h2>
            <p>
                برای آشنایی و شروع کار با سیستم ساز برسا نوین رای می‌توانید ویدیو‌های مقدماتی که زیر برای شما تهیه شده
                است را مشاهده نمایید. آموزش های زیر بصورت مقدامتی برای اشنایی با امکانات ابتدایی سیستم ساز هستند برای
                یادگیری کامل می توانید از طریق پنل خود در صورت داشتن حساب کاربری آموزش‌های بیشتری را داشته باشید.
            </p>
            <div class="grid gap-6 lg:grid-cols-3 p-3">
                <x-box class="flex flex-col">
                    <span class="w-full p my-3 order-2">بخش اول - طراحی موجودیت</span>
                    <video id="episode-video-1" class="video-js aspect-video block w-full h-auto" controls  data-saver="false">
                        <source
                            src="https://barsa.arvanvod.ir/v4wNX7x5AY/ojwN7WN1xv/h_,144_94,240_94,360_94,480_94,720_94,k.mp4.list/master.m3u8"
                            type="application/x-mpegURL">
                        <p class="vjs-no-js">
                            {{__('active your JavaScript in your browser')}}
                        </p>
                    </video>
                </x-box>
                <x-box class="flex flex-col">
                                <span class="w-full p my-3 order-2">
                                    بخش دوم- ساخت فرایند</span>
                    <video id="episode-video-2" class="video-js aspect-video block w-full h-auto" controls
                           data-saver="false">
                        <source
                            src="https://barsa.arvanvod.ir/v4wNX7x5AY/j09REZb7g1/h_,144_103,240_103,360_103,480_103,720_103,k.mp4.list/master.m3u8"
                            type="application/x-mpegURL">
                        <p class="vjs-no-js">
                            {{__('active your JavaScript in your browser')}}
                        </p>
                    </video>
                </x-box>
                <x-box class="flex flex-col">
                    <span class="w-full p my-3 order-2">بخش سوم - ساخت گزارش</span>
                    <video id="episode-video-3" class="video-js aspect-video block w-full h-auto" controls
                           data-saver="false">
                        <source
                            src="https://barsa.arvanvod.ir/v4wNX7x5AY/AX1JYBRPKE/h_,144_116,240_116,360_116,480_116,720_116,k.mp4.list/master.m3u8"
                            type="application/x-mpegURL">
                        <p class="vjs-no-js">
                            {{__('active your JavaScript in your browser')}}
                        </p>
                    </video>
                </x-box>
            </div>
        </section>
    </main>
</x-client-layout>
