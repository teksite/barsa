<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.platforms.platformPages.edit',$page)}}</x-slot>
    <main id="page-content">
    <!-- header -->
    <x-banner-small :title="$page->title" :breadcrumb="$page->breadcrumb()"
                    description="گزارش ساز برسا، پیشرو در دنیای گزارش‌دهی هوشمند"/>

    {{--Intro--}}
        <div class="inner-container">
            <div class="mb-24">
                <p>
                    در دنیای امروز، اطلاعات با سرعتی باورنکردنی در حال تغییر و گسترش است. در نتیجه تصمیم‌گیری‌های
                    هوشمندانه
                    به داده‌های دقیق و قابل‌ فهم وابسته هستند. اما در میان همه این داده‌ها، تنها آن‌هایی که به‌ خوبی
                    تحلیل و
                    گزارش شوند، می‌توانند به تصمیمات استراتژیک منجر شوند. گزارش‌ ساز برسا، پاسخی به این نیاز حیاتی است.
                    این
                    ابزار قدرتمند نه تنها امکان تجزیه و تحلیل دقیق داده‌ها را فراهم می‌کند، بلکه با ارائه گزارش‌هایی
                    جامع و
                    شخصی‌سازی شده، شما را در هر لحظه از مسیر کسب و کارتان به بینشی عمیق‌تر می‌رساند.
                </p>
                <p>
                    وقتی صحبت از تکامل سامانه‌های اطلاعاتی به میان می‌آید، گزارش‌ ساز برسا همان حلقه گمشده‌ای است که با
                    یکپارچگی و دقت بی‌نظیرش، فرآیند تصمیم‌گیری را متحول می‌سازد. اگر به دنبال ابزاری هستید که نه تنها
                    داده‌ها را به گزارش‌های کاربردی تبدیل کند، بلکه نقشه راهی برای آینده‌ای روشن‌تر در اختیارتان بگذارد،
                    گزارش‌ساز برسا همان چیزی است که به دنبال آن بوده‌اید.
                </p>
              <div class="text-center">
                  <div class="p-6 rounded-2xl dark:bg-slate-800 inline-flex mt-12 md:w-3/4 bg-slate-700 shadow-lg mx-auto">
                      <figure>
                          <video src="/uploads/videos/report-maker-intro.mp4" loop autoplay muted poster="/uploads/videos/report-maker-intro.jpg" class="mx-auto"></video>
                          <figcaption class="text-center text-white mt-3" >نمای کلی از گزارش ساز</figcaption>
                      </figure>
                  </div>
              </div>

            </div>
            <section class="mb-24">
                <h2 class="text-center">
                    نقش‌های کلیدی موتور گزارش‌ ساز برسا
                </h2>
                <div
                    x-data=" { tabSelected: 1, tabId: $id('tabs'),
                      tabButtonClicked(tabButton){
                      this.tabSelected = tabButton.id.replace(this.tabId + '-', '');
                      this.tabRepositionMarker(tabButton);
                       const tabButtons = document.querySelectorAll('.tab-button');
                       },
                       tabRepositionMarker(tabButton){
                      this.$refs.tabMarker.style.width=tabButton.offsetWidth + 'px';
                      this.$refs.tabMarker.style.left=tabButton.offsetLeft + 'px';
                      this.$refs.tabMarker.style.top=tabButton.offsetTop + 'px';
                      },
                      tabContentActive(tabContent){
                          return this.tabSelected == tabContent.id.replace(this.tabId + '-content-', '');
                      }
                 }"
                    x-init="tabRepositionMarker($refs.tabButtons.firstElementChild);" class="relative w-full mt-24 mb-6 border border-slate-200">

                    <div x-ref="tabButtons"
                         class=" bg-white w-11/12 md:w-2/3 mx-auto relative flex items-center justify-center text-black select-none -mt-12">
                        <button :id="$id(tabId)" @click="tabButtonClicked($el);" type="button"
                                class="shadow-inner border border-slate-200 relative z-20 inline-flex flex-col items-center justify-center w-full text-sm font-medium transition-all p-6 cursor-pointer whitespace-nowrap tab-button rounded-lg">
                            <i class="tkicon database fill-none stroke-current" size="32"></i>
                            <span class="hidden lg:block mt-3">
                            طراحی و تولید پرس و جوی دیتابیس
                         </span>
                        </button>
                        <button :id="$id(tabId)" @click="tabButtonClicked($el);" type="button"
                                class="shadow-inner border border-slate-200 relative z-20 inline-flex flex-col items-center justify-center w-full text-sm font-medium transition-all p-6 cursor-pointer whitespace-nowrap tab-button rounded-lg">
                            <i class="tkicon export fill-none stroke-current" size="32"></i>
                            <span class="hidden lg:block mt-3">
                             نحوه نمایش خروجی اطلاعات
                        </span>
                        </button>
                        <div x-ref="tabMarker" x-cloak
                             class="absolute left-0 z-10  w-1/2 h-full duration-300 ease-out tab-button-indicator shadow " >
                            <div class="w-full h-full bg-gradient-to-tr to-secondary-300 from-secondary-500 rounded-md shadow-sm"></div>
                        </div>
                    </div>
                    <div class="relative w-full content p-3">

                        <div :id="$id(tabId + '-content')" x-show="tabContentActive($el)" class="relative">
                            <!-- Tab Content 1 - Replace with your content -->
                            <div class="grid gap-6 lg:grid-cols-3 items-center">
                                <div class="lg:col-span-2">
                                    <h3>
                                        طراحی و تولید پرس و جوی دیتابیس
                                    </h3>
                                    <p>
                                        تصور کنید در جهانی از داده‌های بی‌پایان غرق شده‌اید و به دنبال راهی برای استخراج
                                        اطلاعاتی هستید که می‌تواند کسب‌ و کار شما را به سطح بالاتری برساند. اینجاست که
                                        گزارش‌ ساز برسا وارد عمل می‌شود و با امکانات وسیع و کارآمد خود، طراحان را قادر
                                        می‌سازد تا با چند کلیک ساده، عمیق‌ترین و پیچیده‌ترین گزارش‌ها را بدون هیچ‌گونه
                                        درگیری با مدل‌های پیچیده پایگاه داده تهیه کنند.
                                        <br>
                                        با گزارش‌ ساز برسا، کنترل کامل در دستان شماست:
                                    </p>
                                    <ol class="list-decimal list-inside">
                                        <li>
                                            <p class="inline">
                                                <strong> انتخاب موجودیت اصلی</strong>
                                                : اینجا شروع ماجراست! موجودیت اصلی را انتخاب کنید و به سرعت به همه
                                                اطلاعات متصل شوید.
                                            </p>
                                        </li>
                                        <li>
                                            <p class="inline">
                                                <strong> انتخاب فیلدهای نمایش</strong>
                                                : از میان موجودیت‌های اصلی و مرتبط، دقیقاً آنچه که نیاز دارید را برای
                                                نمایش انتخاب کنید.
                                            </p>
                                        </li>
                                        <li>
                                            <p class="inline">
                                                <strong> تعریف شرایط جستجو</strong>
                                                : با تعیین شرط‌های ثابت یا متغیر، گزارش‌های خود را به نهایت دقت و
                                                شخصی‌سازی برسانید.

                                            </p>
                                        </li>
                                    </ol>
                                    <p>
                                        گزارش ساز برسا به شما این امکان را می‌دهد که بدون نیاز به دانش فنی عمیق،
                                        گزارش‌های سفارشی و پیشرفته‌ای بسازید که هرگونه پیچیدگی را به سادگی مدیریت
                                        می‌کنند. گزارشی که شما طراحی می‌کنید، کلیدی است برای باز کردن قفل‌های پنهان
                                        داده‌ها و راهنمایی دقیق‌تر شما در مسیر موفقیت. بگذارید داده‌ها برای شما کار
                                        کنند، نه شما برای داده‌ها!

                                    </p>

                                </div>
                                <div>
                                    <img src="/uploads/images/software/platform/search-database.png" alt="توسعه پذیری سیستم ساز"
                                         width="400" height="400" fetchpriority="low" decoding="async"
                                         class="aspect-square rounded-2xl">
                                </div>
                            </div>
                            <!-- End Tab Content 1 -->
                        </div>

                        <div :id="$id(tabId + '-content')" x-show="tabContentActive($el)" class="relative" x-cloak>
                            <!-- Tab Content 2 - Replace with your content -->
                            <div class="grid gap-6 lg:grid-cols-3 items-center">
                                <div class="lg:col-span-2">
                                    <h3>
                                        نحوه نمایش خروجی اطلاعات
                                    </h3>
                                    <p>
                                        تصور کنید که اطلاعاتی را در اختیار دارید که می‌تواند به چندین شکل مختلف نمایش
                                        داده شود، بدون اینکه ماهیت اصلی آن‌ها تغییر کند. آیا می‌خواهید یک نمودار پویا و
                                        جذاب به کاربران نشان دهید؟ یا شاید ترجیح می‌دهید که اطلاعات به صورت جداول دقیق و
                                        کامل ارائه شوند؟ با گزارش‌ ساز برسا، همه این گزینه‌ها در دستان شماست.
                                    </p>
                                    <p>
                                        این انعطاف‌پذیری فوق‌العاده به شما این امکان را می‌دهد که گزارش‌هایی خلق کنید که
                                        نه تنها دقیق و کارآمد هستند، بلکه با زیبایی و سادگی بصری، تجربه کاربری بی‌نظیری
                                        را نیز ارائه می‌دهند. گزارش‌ ساز برسا به شما این قدرت را می‌دهد تا داستانی که در
                                        داده‌ها نهفته است را به زیباترین شکل ممکن روایت کنید.

                                    </p>
                                </div>
                                <div>
                                    <img src="/uploads/images/software/platform/export-database.png" alt="  نحوه نمایش خروجی اطلاعات"
                                         width="600" height="569" fetchpriority="low" decoding="async"
                                         class="aspect-square rounded-2xl">
                                </div>
                            </div>

                            <!-- End Tab Content 2 -->
                        </div>

                    </div>
                </div>
            </section>
            <section>
                <h2>
                    انواع مدل‌ها نمایشی در گزارش ساز برسا
                </h2>
                <div
                    x-data="{imageGalleryOpened: false, imageGalleryActiveUrl: null, imageGalleryImageIndex: null,imageGallery: [
                    {
                        'photo': '/uploads/images/software/platform/list-report.jpg',
                        'thumb': '/uploads/images/software/platform/list-report-thumb.jpg',
                        'alt': 'نمایش لیستی'
                    },
                    {
                        'photo': '/uploads/images/software/platform/tree-report.jpg',
                        'thumb': '/uploads/images/software/platform/tree-report-thumb.jpg',
                        'alt': 'نمایش درختواره'
                    },
                    {
                        'photo': '/uploads/images/software/platform/unsimilar-report.jpg',
                        'thumb': '/uploads/images/software/platform/unsimilar-report-thumb.jpg',
                        'alt': 'نمایش درخت ناهمگون'
                    },
                    {
                        'photo': '/uploads/images/software/platform/print-report.jpg',
                        'thumb': '/uploads/images/software/platform/print-report-thumb.jpg',
                        'alt': 'نمایش چاپی'
                    },
                    {
                        'photo': '/uploads/images/software/platform/matrix-report.jpg',
                        'thumb': '/uploads/images/software/platform/matrix-report-thumb.jpg',
                        'alt': 'نمایش ماتریسی'
                    },
                    {
                        'photo': '/uploads/images/software/platform/calender-report.jpg',
                        'thumb': '/uploads/images/software/platform/calender-report-thumb.jpg',
                        'alt': 'نمایش تقویمی'
                    },
                    {
                        'photo': '/uploads/images/software/platform/dashboad-report.jpg',
                        'thumb': '/uploads/images/software/platform/dashboad-report-thumb.jpg',
                        'alt': 'نمایش داشبورد'
                    },
                    {
                        'photo': '/uploads/images/software/platform/form-report.jpg',
                        'thumb': '/uploads/images/software/platform/form-report-thumb.jpg',
                        'alt': 'نمایش فرم'
                    },
                    {
                        'photo': '/uploads/images/software/platform/gant-report.jpg',
                        'thumb': '/uploads/images/software/platform/gant-report-thumb.jpg',
                        'alt': 'نمایش گانت'
                    },
                    {
                        'photo': '/uploads/images/software/platform/graph-report.jpg',
                        'thumb': '/uploads/images/software/platform/graph-report-thumb.jpg',
                        'alt': 'نمایش گراف'
                    }
                ],
                imageGalleryOpen(event) {
                    this.imageGalleryImageIndex = event.target.dataset.index;
                    this.imageGalleryActiveUrl = event.target.getAttribute('data-src');
                    this.imageGalleryOpened = true;
                },
                imageGalleryClose() {
                    this.imageGalleryOpened = false;
                    setTimeout(() => this.imageGalleryActiveUrl = null, 300);
                },
                imageGalleryNext(){
                    this.imageGalleryImageIndex = (this.imageGalleryImageIndex == this.imageGallery.length) ? 1 : (parseInt(this.imageGalleryImageIndex) + 1);
                    this.imageGalleryActiveUrl = this.$refs.gallery.querySelector('[data-index=\'' + this.imageGalleryImageIndex + '\']').getAttribute('data-src');
                },
                imageGalleryPrev() {
                    this.imageGalleryImageIndex = (this.imageGalleryImageIndex == 1) ? this.imageGallery.length : (parseInt(this.imageGalleryImageIndex) - 1);
                    this.imageGalleryActiveUrl = this.$refs.gallery.querySelector('[data-index=\'' + this.imageGalleryImageIndex + '\']').getAttribute('data-src');

                }
        }"
                     @image-gallery-next.window="imageGalleryNext()" @image-gallery-prev.window="imageGalleryPrev()"
                     @keyup.right.window="imageGalleryNext();" @keyup.left.window="imageGalleryPrev();" class="w-full h-full select-none">
                    <div
                        class="max-w-6xl mx-auto duration-1000 delay-300 opacity-0 select-none ease animate-fade-in-view"
                        style="translate: none; rotate: none; scale: none; opacity: 1; transform: translate(0px, 0px);">
                        <ul x-ref="gallery" id="gallery" class="grid grid-cols-2 gap-5 lg:grid-cols-5">
                            <template x-for="(image, index) in imageGallery">
                                <li>
                                    <x-box class="!p-0">
                                        <figure x-on:click="imageGalleryOpen">
                                            <img :src="image.thumb" :data-src="image.photo" :alt="image.alt" :data-index="index+1"
                                                 class="object-cover select-none w-full h-auto bg-gray-200 rounded cursor-zoom-in"
                                                 loading="lazy" fetchpriority="low" decoding="async">
                                            <figcaption class="flex items-center justify-between px-3" >
                                                <span x-text="image.alt" class="text-sm">x-text="image.alt"</span>
                                                <i class="tkicon eye fill-none stroke-blue-600"></i>
                                            </figcaption>
                                        </figure>
                                    </x-box>
                                </li>
                            </template>
                        </ul>
                    </div>
                    <template x-teleport="body">
                        <div
                            x-show="imageGalleryOpened"
                            x-transition:enter="transition ease-in-out duration-300"
                            x-transition:enter-start="opacity-0"
                            x-transition:leave="transition ease-in-in duration-300"
                            x-transition:leave-end="opacity-0"
                            @click="imageGalleryClose"
                            @keydown.window.escape="imageGalleryClose"
                            x-trap.inert.noscroll="imageGalleryOpened"
                            class="fixed inset-0 z-[99] flex items-center justify-center bg-black bg-opacity-50 select-none cursor-zoom-out"
                            x-cloak>
                            <div class="relative flex items-center justify-center w-11/12 xl:w-4/5 h-11/12">
                                <div @click="$event.stopPropagation(); $dispatch('image-gallery-prev')"
                                     class="absolute left-0 flex items-center justify-center text-white translate-x-10 rounded-full cursor-pointer xl:-translate-x-24 2xl:-translate-x-32 bg-white/10 w-14 h-14 hover:bg-white/20">
                                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none"
                                         viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M15.75 19.5L8.25 12l7.5-7.5"/>
                                    </svg>
                                </div>
                                <img
                                    x-show="imageGalleryOpened"
                                    x-transition:enter="transition ease-in-out duration-300"
                                    x-transition:enter-start="opacity-0 transform scale-50"
                                    x-transition:leave="transition ease-in-in duration-300"
                                    x-transition:leave-end="opacity-0 transform scale-50"
                                    class="object-contain object-center w-full h-full select-none cursor-zoom-out"
                                    :src="imageGalleryActiveUrl" alt="" style="display: none;">
                                <div @click="$event.stopPropagation(); $dispatch('image-gallery-next');"
                                     class="absolute right-0 flex items-center justify-center text-white -translate-x-10 rounded-full cursor-pointer xl:translate-x-24 2xl:translate-x-32 bg-white/10 w-14 h-14 hover:bg-white/20">
                                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none"
                                         viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

            </section>

        </div>


        {{--FAQ--}}
        @if(isset($meta['faq']) && count($meta['faq']))
            <x-faq.section :faq="$meta['faq']"/>
        @endif


    </main>


</x-client-layout>
