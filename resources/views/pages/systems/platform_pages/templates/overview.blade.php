<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.platforms.platformPages.edit',$page)}}</x-slot>

    <!-- header -->
    <header class="min-h-screen-1/2 h-screen-3/4 flex items-center justify-center bg-primary-950 bg-center bg-cover"
            style="background-image: url('{{$page->banner}}');">
        <div class="bg-no-repeat bg-center bg-cover py-24 w-full">
            <div class="inner-container grid gap-12 md:grid-cols-2 items-center">
                <div>
                    <h1 class="text-white">
                        سیستم ساز چیست؟

                    </h1>
                    <p class="!text-gray-200">
                        <dfn>
                            سیستم ساز
                        </dfn>
                        برسا، یک پلتفرم توسعه کم کد (Low Code Development) برای تولید و توسعه سیستم‌های فرآیندگرا است.
                    </p>
                    <div class="flex items-center justify-start gap-6">
                        <x-links.link-solid :text="__('request demo')" href="/demo-request" title="درخواست جلسه حضوری" color="white"/>
                        <x-links.link-hollow text="نسخه آموزشی" href="/barsa-system-builder/trial-download"  title="دانولد نسخه آموزشی" color="white"/>
                    </div>
                </div>
                <div>
                    <video src="/uploads/videos/system-builder-overview.mp4" loop muted autoplay width="616" height="335"
                           poster="/uploads/videos/system-builder-overview.jpg"
                           class="border-2 border-gray-200 rounded shadow-lg shadow-blue-950">

                    </video>
                </div>
            </div>
        </div>
    </header>
    {{--Intro--}}
    <main id="page-content">
        <div class="inner-container py-24">
            <div class="">
                <div>
                    <strong class="bold text-xl block text-center">
                        برنامه شما برای ایجاد تحول دیجیتال در سازمانتان چیست؟
                    </strong>

                </div>
                <div>
                    <p class="text-center">
                        می‌دانیم که پیاده‌سازی
                        <a href="/blog/تحول-دیجیتال-چیست">
                            تحول دیجیتال
                        </a>
                        ابعاد مختلفی دارد. آموزش، ساختارسازی، تفکر دیجیتال، استراتژی، فناوری و… اینجا در بعد فناوری به
                        شما راهکاری بی‌نظیر می‌دهیم. پلتفرم سیستم ساز، کلید ورود شما به دنیای تحول دیجیتال است.
                    </p>
                </div>
            </div>
            <hr class="my-12">
            <div>
                <div class="block my-12 font-bold text-lg lg:text-4xl !text-center text-primary-900">
                <span class=" block md:inline">
                    سیستم ساز =
                </span>
                    <span class=" block md:inline">
                    <span class="typed-text text-secondary-600" data-text="نرم افزار BPMS + پلتفرم Low Code">
                    نرم افزار BPMS + پلتفرم Low Code
                </span>
                <span class="carousel-blink bg-gray-600">&nbsp;</span>
                </span>
                </div>
                <p class="text-center text-lg leading-9">
                    به زبان ساده، شما توسط سیستم ساز برسا می‌توانید بدون نیاز به دانش عمیق برنامه‌نویسی، نرم افزارهای
                    مورد
                    نیاز سازمان خود را تولید کنید. این نرم افزارها فرآیندمحور خواهند بود و تحقق تحول دیجیتال در سازمان
                    شما
                    را ممکن می‌کنند.
                </p>
            </div>

        </div>
        {{--Explanation--}}
        <section class="inner-container py-12">
            <div class="grid gap-12 md:grid-cols-2 items-center">
                <div class="order-1" data-aos="fade-left" data-aos-anchor-placement="top-bottom">
                    <h2>
                        پلتفرم Low Code چیست؟
                    </h2>
                    <p>
                        <dfn>
                            Low Code Development یا توسعه کم کد
                        </dfn>
                        ، رویکردی است که تولید نرم افزار با کمترین میزان کدنویسی و در
                        اکثر مواقع حتی بدون کدنویسی را ممکن می‌کند. در این روش مهندسان نرم‌افزار و یا حتی کاربران غیر
                        فنی می‌توانند با استفاده از ابزارهای مدل‌سازی، به صورت بصری در یک محیط گرافیکی ساده نرم افزار بسازند و
                        فرآیندها را خودکارسازی کنند. این کار فقط با کشیدن و رها کردن موس (Drag & Drop) قابل انجام خواهد بود.
                    </p>
                    <p>
                        در نتیجه این رویکرد به طور چشمگیری سرعت ساخت و تحویل نرم‌افزارها را نسبت به روش‌های توسعه سنتی
                        افزایش می‌دهد. پلتفرم‌های توسعه کم کد، این امکان را به شرکت‌ها می‌دهند که بتوانند نرم‌افزارهای
                        سفارشی مورد نیاز خود را سریع‌تر و با هزینه کمتر و با کمک تیم‌های بومی خود تولید کنند.

                    </p>
                    <div class="p">
                        <a title=" تفاوت سیستم ساز با bpms" href="/blog/what-is-lowcode">
                           low code چیست؟
                        </a>
                    </div>
                </div>
                <div class="order-2" data-aos="fade-right" data-aos-anchor-placement="top-bottom">
                    <img src="/uploads/images/software/platform/low-code-platform.png" width="400" height="266"
                         alt="سیستم ساز - low code" class="mx-auto" loading="lazy" fetchpriority="low" decoding="async">
                </div>
                <div class="order-4 md:order-3" data-aos="fade-left" data-aos-anchor-placement="top-bottom">
                    <img src="/uploads/images/software/platform/bpms-system-buillder.png" width="400" height="266"
                         alt="سیستم ساز - نرم‌افزار BPMS" class="mx-auto" loading="lazy" fetchpriority="low"
                         decoding="async">

                </div>
                <div class="order-3 md:order-4" data-aos="fade-right" data-aos-anchor-placement="top-bottom">
                    <h2>
                        نرم‌افزار BPMS چیست؟
                    </h2>
                    <p>
                        مطمئناً یکی از اهداف مدیران سازمان‌ها، سرعت دادن و خودکارسازی فرآیندهای کسب‌ و کار است. در این راستا، BPMS (سیستم مدیریت فرآیندهای کسب‌ و کار) به عنوان یک ابزار قدرتمند و هوشمند به کمک می‌آید. این سیستم با فراهم کردن قابلیت‌های مدل‌سازی، تحلیل و بهینه‌سازی فرآیندها، به شما کمک می‌کند تا از اتلاف وقت و منابع جلوگیری کرده، گلوگاه‌های کاری را شناسایی کنید و عملکرد سازمان را به اوج برسانید.
                    </p>
                    <p>
                        اما باید بدانید که سیستم ساز یک BPMS نیست! بلکه فراتر از آن است… شما با سیستم ساز برسا می‌توانید نرم افزارهایی بسازید که در دل خود BPMS دارند و فرآیند محور هستند. در حقیقت BPMS جزئی از سیستم ساز است که در صورت نیاز می‌توانید از آن استفاده کنید.
                    </p>
                    <p>
                        فرایند ساز برسا که جزئی از سیستم ساز برساست، یک BPMS کاملاً بومی است و فارسی سازی شده هیچ نرم افزار دیگری نیست. بنابراین قابلیت توسعه و شخصی سازی آن به راحتی و در کمترین زمان ممکن وجود دارد.
                    </p>
                    <div class="p">
                        <a title=" تفاوت سیستم ساز با bpms" href="/blog/system-builder-vs-bpms">
                            تفاوت سیستم ساز با BPMS
                        </a>
                    </div>
                </div>

            </div>
            {{--Qaute--}}
            <div class="md:w-3/4 mx-auto md:mb-6 mt-24 flex flex-col md:flex-row gap-12 items-start justify-center">
                <x-reference-box logo="/uploads/images/software/platform/forbes.jpg" class="w-full" linkText="forbes"
                                 data-aos="zoom-in"
                                 link="https://www.forbes.com/sites/falonfatemi/2019/06/28/the-future-of-work-is-distributed-heres-how-your-company-can-strategize/?sh=50f59874193d">
                    در سال 2025،
                    <strong class='text-xl text-green-600'>
                        70٪
                    </strong>
                    از نرم افزارهای جدید توسط فناوری‌های
                    <strong class='text-xl text-green-600'>
                        کم یا بدون کد
                    </strong>
                    توسعه می‌یابند
                </x-reference-box>
                <x-reference-box logo="/uploads/images/software/platform/redhat.jpg" class="w-full" linkText="Redhat"
                                 data-aos="zoom-in"
                                 link="https://www.redhat.com/cms/managed-files/mi-451-research-intelligent-process-automation-analyst-paper-f11434-201802.pdf">
                    راهکارهای LowCode و NoCode میتواند تا
                    <strong class='text-xl text-green-600'>
                        90% زمان
                    </strong>
                    ساخت نرم افزارها را کاهش دهند.
                </x-reference-box>

            </div>
        </section>
        {{--STRUCTURE--}}
        <section class="inner-container mb-24">

            <h2 class="text-center">
                سیستم ساز برسا چه بخش‌هایی دارد؟
            </h2>
            <p class="text-center">
                مهمترین و کاردبردی‌ترین بخش‌هایی که در سیستم ساز وجود دارند.
            </p>
            <div class="my-12">
                <ul class="grid md:grid-cols-2 xl:grid-cols-3 gap-6">
                    <li>
                        <section class="x-box">
                            <h3>
                                فرم ساز
                            </h3>
                            <ul class="list-disc list-inside">
                                <li>
                                    شامل انواع فیلدهای نگهداری اطلاعات مانند فیلدهای متنی، عددی، تاریخ و زمان، چند
                                    مقداری، درست/نادرست و …
                                </li>
                                <li>
                                    فیلدهای محاسباتی و اطلاعات ترکیبی
                                </li>
                                <li>
                                    اعتبارسنجی دیتا
                                </li>
                            </ul>
                            <hr class="my-1">
                            <div class="flex justify-center p">
                                <a href="/barsa-system-builder/form-maker" class="text-center">مشاهده</a>
                            </div>
                        </section>
                    </li>
                    <li>
                        <section class="x-box">
                            <h3>
                                فرآیندساز
                            </h3>
                            <ul class="list-disc list-inside">
                                <li>
                                    گردش کارها در سازمان را بر اساس استانداردها
                                </li>
                                <li>
                                    شناسایی گلوگاه‌ها و نقاطی که کارها در آن معطل می‌شود
                                </li>
                                <li>
                                    خودکارسازی انجام کارها بدون نیاز به آموزش پرسنل جدید برای هر فرآیند کاری
                                </li>
                            </ul>
                            <hr class="my-1">
                            <div class="flex justify-center p">
                                <a href="/barsa-system-builder/process-management" class="text-center">مشاهده</a>
                            </div>
                        </section>


                    </li>
                    <li>
                        <section class="x-box">
                            <h3>
                                گزارش ساز
                            </h3>
                            <ul class="list-disc list-inside">
                                <li>
                                    دریافت گزارشات تحلیلی و مقایسه عملکرد توسط نمودارها
                                </li>
                                <li>
                                    گزارشات گرافیکی و چاپی بر اساس معیارهای تعریف شده سازمان
                                </li>
                                <li>
                                    طراحی داشبوردها با مدل هوش تجاری (BI)
                                </li>
                            </ul>
                            <hr class="my-1">
                            <div class="flex justify-center p">
                                <a href="/barsa-system-builder/report-maker" class="text-center">مشاهده</a>
                            </div>
                        </section>
                    </li>
                    <li>
                        <section class="x-box">
                            <h3>
                                امنیت
                            </h3>
                            <ul class="list-disc list-inside">
                                <li>
                                    Authorization & Authentication
                                </li>
                                <li>
                                    رمزنگاری اطلاعات (Data Encryption)
                                </li>
                                <li>
                                    بررسی صحت ورودی و خروجی
                                </li>
                                <li>
                                    مدیریت خطاها و رویدادنگاری (Log & Audit)
                                </li>
                                <li>
                                    امنیت دیتابیس
                                </li>
                            </ul>
                            <hr class="my-1">
                            <div class="flex justify-center p">
                                <a href="/barsa-system-builder/security" class="text-center">مشاهده</a>
                            </div>
                        </section>
                    </li>
                    <li>
                        <section class="x-box">
                            <h3>
                                واسط کاربری
                            </h3>
                            <ul class="list-disc list-inside">
                                <li>
                                    واسط کاربری فیوری
                                </li>
                                <li>
                                    قابلیت شخصی سازی
                                </li>
                                <li>
                                    تولید نرم افزار تحت وب
                                </li>
                                <li>
                                    تولید نرم افزار تحت ویندوز
                                </li>
                                <li>
                                    PWA
                                </li>
                            </ul>
                            <hr class="my-1">
                            <div class="flex justify-center p">
                                <a href="/barsa-system-builder/interface" class="text-center">مشاهده</a>
                            </div>
                        </section>
                    </li>
                    <li>
                        <section class="x-box">
                            <h3>
                                توسعه‌پذیری
                            </h3>
                            <ul class="list-disc list-inside">
                                <li>
                                    تست خودکار
                                </li>
                                <li>
                                    مدیریت وب سرویس
                                </li>
                                <li>
                                    شناسایی کندی پایگاه داده
                                </li>
                                <li>
                                    فریز داده
                                </li>
                                <li>
                                    چند زبانگی
                                </li>
                            </ul>
                            <hr class="my-1">
                            <div class="flex justify-center p">
                                <a href="/barsa-system-builder/plugins" class="text-center">مشاهده</a>
                            </div>
                        </section>
                    </li>
                </ul>
            </div>

            <section>
                <h3 class="text-center">
                    معماری سیستم ساز
                </h3>
                <p class="text-center">
                    جالب است اگر نگاهی به معماری کلی سیستم ساز برسا نیز داشته باشیم. سیستم ساز شامل 4 لایه است که در
                    کنار هم توانایی پیاده سازی انواع نرم افزارها و فرآیندهای سازمانی را فراهم می‌کنند.
                </p>
                <img src="/uploads/images/software/platform/architect-platform.jpg" alt="معماری سیسام ساز - low code"
                     width="900" height="488" loading="lazy" decoding="async" fetchpriority="low" class="mx-auto"
                     data-aos="zoom-out" data-aos-anchor-placement="bottom-bottom">
                <div>
                    <ul class="space-y-6">
                        <li class="flex flex-col md:flex-row items-center md:gap-6" data-aos="fade-left"
                            data-aos-delay="300">
                            <div class="px-3 py-1 rounded min-w-fit w-1/4" style="background-color: #fab244">
                                لایه درونی SPL
                            </div>
                            <div class="border border-slate-200 px-3 py-3 rounded w-full">
                                این لایه، پایین‌ترین بخش معماری سیستم ساز است و سرویس‌های کلیدی و اصلی این زیرساخت را
                                فراهم می‌کند.
                            </div>

                        </li>
                        <li class="flex flex-col md:flex-row items-center md:gap-6" data-aos="fade-left"
                            data-aos-delay="600">
                            <div class="px-3 py-1 rounded min-w-fit w-1/4" style="background-color: #f2704c">
                                لایه سیستم ساز

                            </div>
                            <div class="border border-slate-200 px-3 py-3 rounded w-full">
                                طراحی اصلی سامانه‌ها و فرآیندها در هسته اصلی این معماری، یعنی در لایه سیستم ساز انجام
                                می‌شود.
                            </div>

                        </li>
                        <li class="flex flex-col md:flex-row items-center md:gap-6" data-aos="fade-left"
                            data-aos-delay="900">
                            <div class="px-3 py-1 rounded min-w-fit w-1/4" style="background-color: #73ab62">
                                لایه نمایش
                            </div>
                            <div class="border border-slate-200 px-3 py-3 rounded w-full">
                                لایه نمایش نزدیک‌ترین به کاربر نهایی است. بخش نمایش سامانه‌ها متشکل از بخش‌ها و
                                فناوری‌های مختلف است.

                            </div>

                        </li>
                    </ul>
                </div>
            </section>
        </section>
        {{--CATALOGUE--}}
        <section class="bg-zinc-900 mb-12">
            <div class="bg-no-repeat bg-cover bg-fixed bg-theme-4 py-24">
                <div class="grid gap-12 xl:grid-cols-2 items-center w-11/12 mx-auto">
                    <div>
                        <span class="text-slate-200  text-xl md:text-3xl font-bold mb-3 block">
                            به دنبال اطلاعات بیشتری درباره سیستم ساز می گردید؟
                        </span>
                        <p class="w-full text-slate-200 !mb-0">
                            جهت دریافت اطلاعات بیشتر می‌توانیدکاتالوگ‌های روبرو را دانلود کنید و یا یک زمان دمو رزرو
                            کنید
                        </p>
                        <a href="/demo-request"
                           class="text-white border-slate-200 border-2 rounded-lg px-3 py-1 inline-block my-12 hover:text-zinc-900 hover:bg-slate-200">
                            درخواست دمو
                        </a>

                    </div>
                    <div class="lg:col-span-2 xl:col-span-1">
                        <div class="grid gap-12 md:grid-cols-2">
                            <x-book :catalogue="2"/>
                            <x-book :catalogue="1"/>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        {{--benefits--}}
        @if(isset($meta['benefits']['items']) && count($meta['benefits']['items']))
            <section class="inner-container my-24">
                <h2 class="text-center">
                    مزایای سیستم ساز
                </h2>
                <ul class="p gap-6 grid lg:grid-cols-2 2xl:grid-cols-3">
                    @foreach($meta['benefits']['items'] as $benefit)
                        @if(empty($benefit['title']))
                            @continue
                        @endif
                        <li data-aos="zoom-in" data-aos-delay="{{300 * $loop->index}}">
                            <x-benefit-item :benefit="$benefit"/>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
        {{--FAQ--}}
        <x-faq.section :faq="$meta['faq']"/>

    </main>


</x-client-layout>
