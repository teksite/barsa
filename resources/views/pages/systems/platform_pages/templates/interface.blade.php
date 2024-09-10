<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.platforms.platformPages.edit',$page)}}</x-slot>

    <!-- header -->
    <x-banner-small :title="$page->title" :breadcrumb="$page->breadcrumb()"/>

    {{--Intro--}}
    <main id="page-content">
        <div class="inner-container">
            <div class="mb-24">
                <p class="text-center">
                    وقتی با سیستم‌ ساز برسا کار می‌کنید، نه‌ تنها فرآیندها و فرم‌ها تحت کنترل شماست، بلکه واسط کاربری
                    نرم‌ افزارها نیز دقیقا همان چیزی خواهد بود که شما می‌خواهید. این یعنی شما نه تنها به سادگی می‌توانید
                    طراحی فرآیندها و عملکرد نرم‌ افزار را به دلخواه خود تنظیم کنید، بلکه ظاهر و حس و حال تجربه کاربری
                    نرم‌ افزار نیز کاملاً مطابق سلیقه و نیاز شما خواهد بود.
                </p>
                <p class="text-center">
                    یکی از جذابیت‌های سیستم‌ ساز برسا، این است که به شما آزادی عمل کامل در طراحی واسط کاربری می‌دهد.
                    برخلاف بسیاری از ابزارهای دیگر که شما را به انتخاب‌هایی خاص محدود می‌کنند، برسا دنیایی از امکانات را
                    پیش روی شما قرار می‌دهد

                </p>
            </div>

            <section class="grid md:grid-cols-2 gap-12 mb-24 items-center">
                <div>
                    <h2>
                        واسط کاربری استاندارد برسا: استاندارد فیوری (Fiori)
                    </h2>
                    <p>
                        سیستم‌ ساز برسا به صورت پیش‌فرض از استاندارد واسط کاربری فیوری (Fiori) استفاده می‌کند. فیوری یک
                        استاندارد طراحی محبوب و مدرن است که توسط SAP توسعه داده شده و برای ارائه یک تجربه کاربری ساده،
                        مینیمال و در عین حال زیبا شناخته می‌شود. با این واسط کاربری، نرم‌ افزار شما نه‌ تنها شیک و
                        کاربرپسند خواهد بود، بلکه مطابق با استانداردهای بین‌المللی طراحی شده و آماده است تا به سرعت
                        نیازهای سازمان شما را برآورده کند.
                    </p>
                </div>
                <div>
                    <img src="/uploads/images/software/platform/fiori-ui.jpg" alt="استاندارد فیوری (Fiori)" decoding="async" loading="lazy" fetchpriority="low" width="600" height="400" >
                </div>
            </section>
            <section class="grid md:grid-cols-2 gap-12 mb-24 items-center">
                <div class="order-2 md:order-1">
                    <img src="/uploads/images/software/platform/customizing-ui.gif" alt="شخصی سازی UI" decoding="async" loading="lazy" fetchpriority="low" width="600" height="400" >

                </div>
                <div class="oder-1 md:order-2">
                    <h2>
                        واسط کاربری سفارشی: طراحی دست شماست!
                    </h2>
                    <p>
                        اما اگر شما به دنبال طراحی خاص‌تر و منحصر به فرد هستید، می‌توانید واسط کاربری مورد نظر خود را به
                        صورت کاملاً سفارشی طراحی کنید. با برسا، می‌توانید هر طرح و استانداردی که به ذهن شما می‌رسد را
                        پیاده‌سازی کنید. شاید بخواهید از رنگ‌های سازمانی خود استفاده کنید، یا یک واسط کاربری کاملاً
                        متفاوت و خلاقانه طراحی کنید. حتی اگر به دنبال یک طراحی کلاسیک و رسمی هستید یا چیزی فوق‌العاده
                        نوآورانه و پویا می‌خواهید، با برسا هیچ محدودیتی ندارید. همه چیز دست شماست.
                    </p>
                </div>

            </section>
            <section class="grid md:grid-cols-2 gap-12 mb-24 items-center">
                <div>
                    <h2>
                        انواع واسط کاربری نرم افزارهای برسا

                    </h2>
                    <ul>
                        <li>
                            <p>
                                <dfn class="font-bold">
                                    واسط کاربری ویندوز
                                </dfn>
                                : هماهنگی کامل با محیط ویندوز و کاربری روان و ساده
                            </p>
                        </li>
                        <li>
                            <p>
                                <dfn class="font-bold">
                                    واسط کاربری وب
                                </dfn>
                                : قابل ارائه در 3 نسخه ExtJs، Angular و React
                            </p>
                        </li>
                        <li>
                            <p>
                                <dfn class="font-bold">
                                    واسط کاربری موبایل
                                </dfn>
                                : قابل اجرا بر روی گوشی‌­های هوشمند مبتنی بر اندروید و IOS
                            </p>
                        </li>
                        <li>
                            <p>
                                <dfn class="font-bold">
                                    واسط کاربری کارتابلی
                                </dfn>
                                : محل دریافت تمامی کارهای فرآیندی و موردی به صورت کاربر محور و سمت محور
                            </p>
                        </li>
                        <li>
                            <p>
                                <dfn class="font-bold">
                                    واسط کاربری داشبوردی
                                </dfn>
                                : طراحی انواع داشبوردهای مدیریتی توسط موتور هوش تجاری سیستم ساز برسا
                            </p>
                        </li>
                        <li>
                            <p>
                                <dfn class="font-bold">
                                    واسط کاربری پورتالی
                                </dfn>
                                : بستری یکپارچه برای استفاده منعطف کاربران و ذینفعان درون و برون سازمانی
                            </p>
                        </li>
                    </ul>
                </div>
                <div>
                    <img src="/uploads/images/software/platform/different-ui.jpg" alt="انواع واسط کاربری نرم‌افزارهای برسا" decoding="async" loading="lazy" fetchpriority="low" width="600" height="400" >

                </div>
            </section>

        </div>
        {{--FAQ--}}
        @if(isset($meta['faq']) && count($meta['faq']))
            <x-faq.section :faq="$meta['faq']"/>
        @endif


    </main>


</x-client-layout>
