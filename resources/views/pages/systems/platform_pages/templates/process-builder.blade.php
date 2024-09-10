<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.platforms.platformPages.edit',$page)}}</x-slot>

    <!-- header -->
    <x-banner-small :title="$page->title" :breadcrumb="$page->breadcrumb()" description="فرایند ساز برسا فراتر از یک BPMS"/>

    {{--Intro--}}
    <main id="page-content">
        <section class="inner-container mb-24">
            <div>
                <p class="text-center">
                    در جهت مدیریت فرایندهای کسب و کار سازمان خود شاید تجربه استفاده از BPMS را داشته باشید…
                    <br>
                    آیا BPMS به تنهایی نیازهای سازمان شما را رفع کرده؟
                    <br>
                    اگر به چیزی بیشتر از یک BPMS نیاز دارید، فرایند ساز برسا برای شماست…

                </p>
            </div>
        </section>

        <section class="inner-container my-24">

            <div class="grid gap-12 lg:grid-cols-2 mb-24 items-center">
                <div>
                    <p>
                        فرایندساز برسا یک ابزار قدرتمند و بومی است که به شما امکان می‌دهد فرآیندهای سازمانی خود را به ساده‌ترین
                        و کارآمدترین شکل ممکن طراحی، اجرا و مدیریت کنید. با پوشش کامل استاندارد BPMN2، این ابزار به شما اطمینان
                        می‌دهد که تمام جزئیات و پیچیدگی‌های فرآیندهای شما به درستی پیاده‌سازی شده‌اند.
                        <br>
                        ویژگی‌های کلیدی فرایندساز برسا عبارتند از:
                    </p>
                    <ol class="list-decimal">
                        <li>
                            <p>
                                <strong><dfn> پشتیبانی کامل از استاندارد BPMN2</dfn></strong>
                                : تمامی المان‌های ضروری این استاندارد در فرایندساز برسا به خوبی پیاده‌سازی شده‌اند، تا
                                شما بتوانید بدون محدودیت فرآیندهای خود را طراحی کنید.

                            </p>
                        </li>
                        <li>
                            <p>
                                <strong><dfn> رابط کاربری ساده و کاربرپسند</dfn></strong>
                                : طراحی فرآیندها با این ابزار به لطف رابط کاربری ساده و بصری، حتی برای کاربرانی که تخصص فنی ندارند نیز آسان است.
                            </p>
                        </li>
                        <li>
                            <p>
                                <strong><dfn>انعطاف‌پذیری بالا </dfn></strong>
                                : برسا به شما اجازه می‌دهد فرآیندها را به طور کامل سفارشی‌ سازی کرده و طبق استاندارد مورد نظر خود  آن‌ها را با نیازهای خاص سازمان خود تطبیق دهید.
                            </p>
                        </li>
                        <li>
                            <p>
                                <strong><dfn>قابلیت یکپارچگی با سایر سیستم‌ها </dfn></strong>
                                : این ابزار به راحتی با سایر سیستم‌ها و نرم‌ افزارهای سازمانی شما یکپارچه می‌شود، تا مدیریت فرآیندها در یک محیط هماهنگ و یکپارچه انجام شود.
                            </p>
                        </li>
                    </ol>
                </div>
                <div>
                    <img src="/uploads/images/software/platform/bpms-system-builder.png" width="600" height="600"
                         class="sticky top-1" alt="فرآیند سازی در سیستم ساز برسا" decoding="async" fetchpriority="low"
                         loading="lazy">
                </div>
            </div>
            <div >
                <p>
                    با گسترش استفاده از استاندارد BPMN2 به عنوان زبان مدل‌سازی فرایندهای سازمانی، کاربران بیشتر از همیشه انتظار دارند که هر نرم‌ افزار BPMS، المان‌های این استاندارد را به خوبی پوشش دهد. میزان پوشش این المان‌ها یکی از معیارهای اصلی در ارزیابی نرم‌ افزار bpms محسوب می‌شود.
                </p>
                <p>
                البته باید گفت که تمام این المان‌ها از نظر اهمیت و کاربرد یکسان نیستند، اما وقتی یک نرم‌ افزار bpms بتواند حداکثر این المان‌ها را پشتیبانی کند، به طراحان فرآیند و کاربران این اطمینان را می‌دهد که با یک نرم افزار bpms قوی و کارآمد سروکار دارند.
                </p>
                <p>
                    در عکس زیر، لیست المان‌های استاندارد BPMN2 که در ابزار سیستم ساز برسا پیاده‌سازی شده‌اند را می‌بینید. این ابزار، با پوشش گسترده این المان‌ها، به شما کمک می‌کند تا با خیالی آسوده و با امکاناتی پیشرفته، فرآیندهای سازمانی خود را طراحی و مدیریت کنید.
                </p>
                <div class="text-center">
                    <x-box class="inline-flex mx-auto mt-12 md:w-3/4 bg-slate-700 shadow-lg">
                        <video src="/uploads/videos/workflow-bpms.mp4" poster="/uploads/videos/workflow-bpms-cover.jpg" autoplay loop  preload="auto" class=" border-2 border-slate-200 rounded "></video>

                    </x-box>
                </div>

            </div>

        </section>

        {{--FAQ--}}
        @if(isset($meta['faq']) && count($meta['faq']))
            <x-faq.section :faq="$meta['faq']"/>
        @endif


    </main>


</x-client-layout>
