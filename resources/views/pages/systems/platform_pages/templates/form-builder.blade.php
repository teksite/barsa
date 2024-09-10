<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.platforms.platformPages.edit',$page)}}</x-slot>

    <!-- header -->
    <x-banner-small :title="$page->title" :breadcrumb="$page->breadcrumb()"
                    description="فرم ساز، نظم‌دهنده فرآیندها و داده‌ها!"/>
    {{--Intro--}}
    <main id="page-content">
        <section class="inner-container my-24">
            <div class="grid gap-12 lg:grid-cols-2 mb-12 items-center border border-slate-200 rounded p-6">
                <div>
                    <h2>
                        فرم ساز چیست؟
                    </h2>
                    <p>
                        نظم، مهم‌ترین معیاری است که عملکرد سازمان شما را متفاوت می‌کند…
                        <br>
                        چطور می‌توانید نظم را در داده‌های سازمان خود پیاده‌سازی کنید؟
                    </p>
                    <p>
                        در دنیای توسعه سامانه‌ها و فرآیندها، اولین و مهم‌ترین مرحله، طراحی ساختار داده است. فرم‌ها
                        می‌توانند این ساختار داده را برای ما ایجاد کنند. در سیستم‌ساز برسا، همه اطلاعات توسط فرم‌ها
                        دسته‌بندی می‌شوند.
                    </p>
                    <p>
                        در
                        <a href="/barsa-system-builder/what-is-system-maker" title="مشاهده برگه نگاه کلی به سیستم ساز">پلتفرم
                            سیستم ساز</a>

                        برسا، طراحی فرم‌های ورود اطلاعات و ایجاد جداول برای نگهداری اطلاعات به
                        شیوه‌ی شیءگرا انجام می‌شود. به زبان ساده، این یعنی تصور کنید همه اطلاعات را در کشوهای جداگانه و
                        مرتب بگذارید، نه اینکه همه را در یک کیف بزرگ بریزید و هر دفعه دنبال چیزی بگردید.
                    </p>
                    <p>
                        این رویکرد برخلاف برخی نرم‌افزارهای <abbr title="Business Process Management System">BPMS</abbr>
                        که داده‌ها ساختار مستقل و نظام‌مندی ندارند، مدیریت
                        اطلاعات را منظم و کارآمد می‌کند. یعنی همه چیز را سر جای خودش قرار می‌دهد.
                    </p>
                    <p>
                        در این رویکرد، برای هر فرم اطلاعاتی یک جدول متناظر در پایگاه داده ایجاد می‌شود که دسترسی به
                        اطلاعات و استفاده از آن در سایر فرآیندها را کاملا تعریف شده و ساختارمند می‌کند.
                    </p>


                </div>
                <div>
                    <video src="/uploads/videos/form-builder-intro.mp4" width="900" height="500" loop autoplay
                           poster="/uploads/videos/form-builder-intro.jpg"
                           class="border-2 border-slate-200 rounded-lg shadow-lg"></video>
                </div>
            </div>
            <div class="mb-12">
                <p class="text-center text-lg leading-9 font-bold">
                    به عبارتی، سیستم ساز برسا داده‌های شما را درون فرم‌های منظم و استاندارد قرار می‌دهد و دسترسی شما را
                    به اطلاعات، راحت می‌کند.
                </p>
            </div>
            <div class="mb-12 grid lg:grid-cols-3 gap-6">
                <div class="bg-zinc-800 rounded-lg ">
                    <div class="bg-theme-1 p-6 ">
                        <span class="text-3xl text-white block mb-6">
                        ساخت فرم با چند کلیک ساده
                    </span>
                        <p class="text-gray-400">
                            بدون نیاز به دانش برنامه‌نویسی
                        </p>
                    </div>
                </div>
                <div class="bg-zinc-800 rounded-lg ">
                    <div class="bg-theme-1 p-6 ">
                    <span class="text-3xl text-white block mb-6">
                        امکان دریافت گزارش از فرم‌ها
                    </span>
                        <p class="text-gray-400">
                            متصل به ماژول گزارش ساز
                        </p>
                    </div>
                </div>
                <div class="bg-zinc-800 rounded-lg ">
                    <div class="bg-theme-1 p-6 ">
                    <span class="text-3xl text-white block mb-6">
                        اتصال به تمام نرم افزارها

                    </span>
                        <p class="text-gray-400">
                            یکپارچگی و جامعیت در سطح سازمان
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <div class="inner-container my-24">
            {{--Feilds Type--}}
            <section class="grid gap-12 md:grid-cols-2 mb-24">
                <div>
                    <h3>
                        فیلدهای اطلاعاتی در فرم‌ ساز
                    </h3>
                    <p>
                        تنوع فیلدهای اطلاعاتی و سادگی طراحی فرم‌های پیچیده، یکی از اصلی‌ترین نقاط قوت سیستم ساز برسا
                        است. شما حتی امکان تعریف فیلدهای شخصی و دلخواه خود را نیز دارید. سیستم ساز برسا از فرمت‌های
                        مختلف پشتیبانی می‌کند و امکان جستجو در آنها وجود دارد.
                        <br>
                        انواع فیلدهای از پیش تعریف شده در سیستم‌ساز برسا عبارتند از:
                    </p>
                    <ul class="list-inside list-disc">
                        <li> انواع فیلدهای متنی چند خطی</li>
                        <li> انواع فیلدهای عددی</li>
                        <li> فیلدهای چند مقداری</li>
                        <li> فیلدهای تاریخ و ساعت با پشتیبانی همزمان تقویم شمسی و میلادی</li>
                        <li> فیلدهای رابطه‌ای: لیستی، انتخاب از لیست، درختوارهای، پشتیبانی از شمولیت</li>
                        <li> فیلدهای خاص : ساختار سازمانی و …</li>
                        <li> فیلدهای تصویر، آیکون، رنگ</li>
                        <li> فیلدهای لیست تصاویر با امکان دسته‌بندی تصاویر</li>
                        <li> فیلدهای فایل با امکان جستجو در محتوای، ورژن گذاری و انتشار</li>
                        <li> فیلدهای انواع فایل‌های آفیس با امکان جستجو و نمایش ویرایشگر word در برنامه</li>
                        <li> و …</li>
                    </ul>
                </div>
                <div>
                    <img src="/uploads/images/software/platform/feilds-types.png" width="600" height="400"
                         class="sticky top-1" alt="فیلدهای اطلاعاتی در فرم‌ ساز" decoding="async" fetchpriority="low"
                         loading="lazy">
                </div>
            </section>
            {{--Buttons Type--}}
            <section class="grid gap-12 md:grid-cols-2 mb-24">
                <div class="order-2 md:order-1">
                    <img src="/uploads/images/software/platform/button-types.png" width="600" height="400"
                         class="sticky top-1" alt="دستورات و دکمه‌های فرم‌ ساز" decoding="async" fetchpriority="low"
                         loading="lazy">
                </div>
                <div class="order-1 md:order-2">
                    <h3>
                        دستورات و دکمه‌های فرم‌ ساز
                    </h3>
                    <p>
                        در فرم ساز برسا، می‌توانید به راحتی دکمه‌ها و دستورات اجرایی مورد نظر خود را در فرم‌ها قرار
                        دهید. این ویژگی به کاربران کمک می‌کند تا عملکردهای خاص را هم به راحتی در فرم‌ها تعریف کنند. به
                        عنوان مثال، یک دکمه می‌تواند برای ذخیره اطلاعات وارد شده، ارسال فرم یا حتی انجام محاسبات خاص
                        مورد استفاده قرار گیرد.
                    </p>
                    <ul>
                        <li> یکی از طریق دستورات پویای از پیش تعریف شده که به سادگی و با Drag and Drop می‌توان آن‌ها را
                            به دکمه‌ها متصل کرد،
                        </li>
                        <li> دیگری از طریق برنامه‌نویسی که برای کاربران با تجربه‌تر این امکان را فراهم می‌آورد که
                            عملکردهای پیچیده‌تری را طراحی کنند.
                        </li>

                    </ul>
                    <p>
                        اجرای این دکمه‌ها به دو روش انجام می‌شود:
                    </p>
                    <ul class="list-inside list-disc">
                        <li> اجرای کد منطق کاری</li>
                        <li> اجرای گزارش، دستور یا فرآیند
                        <li> نمایش پیغام</li>
                        <li> اجرای کد واسط کاربری</li>
                        <li> نمایش صفحه زیرسیستم</li>
                        <li> خروجی به Excel</li>
                        <li> نمایش گزارش خارجی</li>
                        <li> باز کردن لینک</li>
                        <li> اجرای تابع وب</li>
                        <li> چاپ</li>
                        <li> نمایش راهنما</li>
                        <li> ورود از اکسل فرم</li>
                        <li> و …</li>

                    </ul>
                </div>
            </section>
            {{--Security--}}
            <section class="grid gap-12 md:grid-cols-2 mb-24">
                <div>
                    <h3>
                        امنیت اطلاعات در فرم ساز
                    </h3>
                    <p>
                        امنیت در فرم ساز برسا، در تعریف سطوح دسترسی افراد به فرم معنا می‌شود. فرم ساز برسا این قابلیت
                        ویژه را دارد که بتوانید هر نوع سطح دسترسی را در آن ایجاد کنید. شما می‎‌توانید حتی دسترسی به
                        فیلدهای خاصی از یک فرم را نیز محدود کنید. چند مورد از سطوح دسترسی موجود در فرم ساز برسا عبارتند
                        از:
                    </p>
                    <ul class="list-inside list-disc">
                        <li>
                            <strong>امنیت موجودیت</strong>
                            : تعیین دسترسی ویرایش حذف و مشاهده موجودیت فرم
                        </li>
                        <li>
                            <strong>امنیت فیلدها</strong>
                            : تعیین دسترسی به ویرایش و مشاهده فیلد
                        </li>
                        <li>
                            <strong>امنیت رکوردها</strong>
                            : تعیین دسترسی ویرایش حذف و مشاهده هر رکورد
                        </li>
                        <li>
                            <strong>امنیت دکمه‌ها</strong>
                            : تعیین دسترسی مشاهده دکمه ها
                        </li>


                    </ul>
                </div>
                <div>
                    <img src="/uploads/images/software/platform/security-form.png" width="600" height="400"
                         class="sticky top-1" alt="امنیت اطلاعات در فرم ساز" decoding="async" fetchpriority="low"
                         loading="lazy">
                </div>
            </section>
            {{--UI--}}
            <section class="grid gap-12 md:grid-cols-2 mb-24">
                <div class="order-2 md:order-1">
                    <img src="/uploads/images/software/platform/custom-ui.png" width="600" height="400"
                         class="sticky top-1" alt="طراحی نما و چیدمان فرم ساز" decoding="async" fetchpriority="low"
                         loading="lazy">
                </div>
                <div class="order-1 md:order-2">
                    <h3>
                        طراحی نما و چیدمان فرم ساز
                    </h3>
                    <p>
                        در طراحی فرم‌های اطلاعاتی، یکی از ویژگی‌های خیلی مهم، امکان طراحی چیدمان فرم با استفاده از
                        قابلیت کشیدن و رها کردن (Drag & Drop) است. با این ویژگی، می‌توانید نماهای مورد نظر خود را به
                        راحتی طراحی کنید. علاوه بر این، هر موجودیت می‌تواند به طور نامحدود با انواع نماها نمایش داده
                        شود، تا بسته به نیاز، بهترین حالت را برای نمایش اطلاعات انتخاب کنید. این یعنی انعطاف‌پذیری بالا
                        در طراحی فرم‌ها!
                        <br>
                        در فرم ساز برسا، موارد زیر در اختیار شماست و طبق نیاز شما شکل می‌گیرید:

                    </p>
                    <ul class="list-disc list-inside">
                        <li> انتخاب فیلدها</li>
                        <li> چیدمان نما</li>
                        <li> کنترل قوانین</li>

                    </ul>
                </div>
            </section>

        </div>


        {{--FAQ--}}
        @if(isset($meta['faq']) && count($meta['faq']))
            <x-faq.section :faq="$meta['faq']"/>
        @endif


    </main>


</x-client-layout>
