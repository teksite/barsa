<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.pages.edit',$page)}}</x-slot>

    <main id="page-content" class="aim-page">
        <x-banner.big :title="$page->title" :image="$page->banner"
                      :breadcrumb="['طرح مشاوره رایگان مدیریت هزینه و افزایش بهره وری'=>'']"/>
        <div class="inner-container ">
            <div class="my-24 gap-12 grid xl:grid-cols-2 ">
                <div class="">
                    <div>
                        <p class="text-sm font-bold text-slate-600 block mb-3">
                            طرح مشاوره رایگان مدیریت هزینه و افزایش بهره وری
                        </p>
                        <p class="h3 block mb-3">
                            طرح
                            <span class="first-red">
                                مشاوره
                            </span>
                            رایگان
                            <span class="first-red">
                                مدیریت
                            </span>
                            <span class="first-red">
                                هزینه
                            </span>
                            و
                            <span class="first-red">
                                افزایش
                            </span>
                            <span>
                                بهره وری
                            </span>
                        </p>
                    </div>

                    <div class="mb-6">
                        <p>
                            شرایط امروز کسب و کارها به گونه ای است که حفظ وضع موجود و تاب‌آوری کسب و کار، به اولین
                            اولویت
                            همه صنایع تبدیل شده است.
                        </p>
                        <p>
                            دراین شرایط استفاده بهینه از منابع موجود از اهمیت ویژه و حیاتی برخوردار هست. متاسفانه در
                            اکثریت
                            کسب و کارها، به نظر میرسد مدیران ارشد به دلیل عدم بهره مندی از زیرساختهای مناسب نرم افزاری،
                            قادر
                            به تحلیل دقیق و در لحظه وضعیت سازمان خود نیستند و همین امر ممکن است لطمات جبران ناپذیری به
                            بدنه
                            کسب و کار وارد نماید.
                        </p>

                        <p>
                            هدف ما از این طرح، کمک به شناسایی گلوگاه های سازمان و ارائه راه حلهای مبتنی بر فناوری
                            اطلاعات به
                            گونه ای است که نهایتا سازمان هزینه اضافه ای مازاد بر هزینه های جاری انجام ندهد و هزینه اجرای
                            طرح، از محل صرفه جوئیها و یا افزایش درآمد قابل لمس تامین شود.
                        </p>

                    </div>
                </div>
                <section class="">
                    <x-box class="relative !p-6">
                        <h2 class="text-center mt-6">
                            فرم مشاوره
                        </h2>
                        <p class="text-sm text-center">
                            برای رزرو مشاوره رایگان و اختصاص یک جلسه تخصصی، همین امروز با ما تماس بگیرید.
                        </p>

                        <x-form::layout id="12"/>
                        <i class="tkicon stroke-none fill-gray-200  absolute -z-10 -start-6 -top-8 hidden md:block"
                           data-icon="circle-texture" size="67"></i>
                        <i class="tkicon stroke-none fill-gray-200  absolute -z-10 -end-6 -bottom-8 hidden md:block"
                           data-icon="circle-texture" size="67"></i>
                    </x-box>
                </section>
            </div>
            <div>
                <h2>
                    مشاوره رایگان کسب‌وکار: گامی عملی برای شناسایی و رفع گلوگاه‌های پنهان سازمانی
                </h2>
                <p>
                    آیا در مدیریت هزینه‌ها، تسریع فرآیندها یا ارتقای بهره‌وری سازمان خود با چالش‌هایی مواجه هستید؟
                </p>
                <p>
                    شرکت برسا با بیش از ۲۰ سال تجربه در پیاده‌سازی سیستم‌های سازمانی، با هدف کمک به مدیران برای شناسایی
                    دقیق مشکلات پنهان و ارائه راهکارهای عملیاتی، طرح مشاوره رایگان را راه‌اندازی کرده است.
                </p>
                <h3>
                    از پیچیدگی تا راه‌حل‌های ساده و اثربخش
                </h3>
                <p>
                    ما به جای پیشنهاد تغییرات پرهزینه و کلان، رویکردی ساده اما مؤثر را پیشنهاد می‌دهیم:
                </p>
                <p>
                    ارزیابی اولیه گردش کار فعلی سازمان، شناسایی نقاط اتلاف منابع، و ارائه راهکارهای ملموس با ریسک پایین
                    و قابلیت اجرا در کوتاه‌مدت.
                </p>
                <img src="/uploads/images/svg/consult-animation.svg" alt="مشاوره رایگان برسا نوین رای" width="900" height="600" class="mx-auto my-6">

            </div>
            <section class="my-24">
                <h2 class="text-center text-primary-700">
                    چه چیزی در این مشاوره دریافت می‌کنید؟
                </h2>
                <p class="text-center">
                    در یک جلسه رایگان یک ‌روزه، موارد زیر را با شما بررسی می‌کنیم:
                </p>
                <div class="grid lg:grid-cols-3 gap-6">
                    <figure class="text-center x-box">
                        <img src="{{'/uploads/images/pages/mahab-resources.png'}}" alt="ناکارآمدی فرآیندها"
                             width="100" height="100" class="mx-auto" fetchpriority="low"
                             decoding="async" loading="lazy">
                        <figcaption>
                            شناسایی سه نقطه کلیدی اتلاف منابع در سازمان شما
                        </figcaption>
                    </figure>
                    <figure class="text-center x-box">
                        <img src="{{'/uploads/images/pages/mahab-roadmap.png'}}" alt="شناسایی کلیدی اتلاف منابع"
                             width="100" height="100" class="mx-auto" fetchpriority="low"
                             decoding="async" loading="lazy">
                        <figcaption>
                            ارائه نقشه راه عملیاتی برای کاهش هزینه‌ها یا بهبود عملکرد بدون نیاز به سرمایه‌گذاری سنگین
                        </figcaption>
                    </figure>
                    <figure class="text-center x-box">
                        <img src="{{'/uploads/images/pages/mahab-analyze.png'}}" alt="تحلیل گردش فرآیندها"
                             width="100" height="100" class="mx-auto" fetchpriority="low"
                             decoding="async" loading="lazy">
                        <figcaption>
                            تحلیل گردش فرآیندها و ارائه راهکارهای ساده‌سازی یا اتوماسیون مراحل کلیدی
                        </figcaption>
                    </figure>


                </div>
            </section>
            <section class="grid gap-6 md:grid-cols-2 my-12 items-center">
                <div>
                    <p class="h3">
                        آیا می‌دانید ناکارآمدی فرآیندها چقدر از بودجه‌تان را می‌بلعد؟
                    </p>
                    <ul class="list-disk list-inside">
                        <li>
                            <p>
                                • تأخیر در پردازش سفارش‌ها ممکن است تا ۲۰٪ از مشتریان را به سمت رقبا سوق دهد.
                            </p>
                        </li>
                        <li>
                            <p>
                                • عدم مدیریت صحیح موجودی می‌تواند بخشی از سرمایه‌تان را ماه‌ها در انبار بلوکه کند.
                            </p>
                        </li>
                        <li>
                            <p>
                                • ناکارآمدی در هماهنگی بین مالی، فروش و انبار، گلوگاه‌های پنهانی ایجاد می‌کند که
                                هزینه‌ساز هستند.
                            </p>
                        </li>
                    </ul>
                    <p class="font-bold">
                        تحلیل اولیه ما نشان داده که سازمان‌ها می‌توانند بدون کاهش نیروی انسانی، تا ۳۰٪ از هزینه‌های
                        عملیاتی خود را ظرف ۶ ماه کاهش دهند.
                    </p>
                </div>
                <div>
                    <img src="{{'/uploads/images/pages/unmanaged-prpcess.jpg'}}" alt="ناکارآمدی فرآیندها" width="400"
                         height="400" class="mx-auto w-full h-auto" fetchpriority="low" decoding="async" loading="lazy">
                </div>

            </section>
            <section class="grid gap-6 md:grid-cols-2 my-12 items-center">
                <div class="order-2 md:order-1">
                    <img src="{{'/uploads/images/pages/ignoring-problems.jpg'}}" alt="نادیده مشکلات" width="400"
                         height="400" class="mx-auto w-full h-auto" fetchpriority="low" decoding="async" loading="lazy">
                </div>
                <div class="order-1 md:order-2">
                    <p class="h3">
                        آنچه سازمان‌ها معمولاً نادیده می‌گیرند
                    </p>
                    <p>
                        تجربه ما ثابت کرده است که بسیاری از چالش‌های سازمانی به نرم‌افزار مرتبط نیست، بلکه به <strong>نحوه
                            استفاده از سیستم‌ها</strong> بازمی‌گردد. سه نقطه کور رایج که بسیاری از مدیران از آن
                        بی‌خبرند:
                    </p>
                    <ul class="list-disk list-inside">
                        <li>
                            <p>
                                <strong>فرآیندهای پنهان</strong>: کارهایی که خارج از چارچوب رسمی انجام می‌شود و هیچ‌کس
                                آن‌ها را نمی‌سنجد.
                            </p>
                        </li>
                        <li>
                            <p>
                                <strong>گزارش‌های بی‌اثر</strong>: داده‌هایی که یا دیر می‌رسند یا آن‌قدر بی‌کیفیت‌اند که
                                تصمیم‌گیری را مختل می‌کنند.
                            </p>
                        </li>
                        <li>
                            <p>
                                <strong>اصطکاک بین واحدها</strong>: ناهماهنگی بین بخش‌ها (مانند مالی، فروش، انبار) که
                                باعث کندی و هزینه‌های اضافی می‌شود.
                            </p>
                        </li>

                    </ul>
                    <p class="font-bold">
                        تحلیل اولیه ما نشان داده که سازمان‌ها می‌توانند بدون کاهش نیروی انسانی، تا ۳۰٪ از هزینه‌های
                        عملیاتی خود را ظرف ۶ ماه کاهش دهند.
                    </p>
                </div>
            </section>
            <p class="text-center">
                ما کنار شما هستیم تا سریع‌ترین و عملی‌ترین گام‌ها را برای کاهش هزینه و افزایش بهره‌وری
                سازمان‌تان بردارید.
            </p>
        </div>
    </main>

</x-client-layout>
