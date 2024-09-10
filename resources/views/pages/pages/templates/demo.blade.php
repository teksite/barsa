<x-client-layout :seo="$seo">
<x-slot name="editAddressPage">{{route('admin.pages.edit',$page)}}</x-slot>

    <main id="page-content" class="aim-page">
        <x-banner :title="$page->title" :image="$page->banner"  :breadcrumb="['تماس با برسا'=>'']" />
        <div class="inner-container my-24 gap-12 grid xl:grid-cols-2 ">
            <div class="">
                <img src="{{compressImage('/uploads/images/pages/challenege-demo.png')}}" alt="درخوات دمو برسا نوین رای" width="400" height="230" class="mx-auto mb-6 w-full h-auto"  loading="lazy"  fetchPriority="high" decoding="sync">
                <div class="mb-6">
                    <span class="text-center text-primary-900 leading-6 font-bold text-2xl md:text-3xl dark:text-gray-200 block mb-6">
                    ما را به چالش بکشید
                </span>
                    <p>
                        در صورت تمایل به آشنایی بیشتر و مشاهده امکانات نرم‌افزار‌های تولید شده توسط شرکت
                        برسا نوین رای، می‌توانید فرم درخواست دمو را پر نمایید؛ همکاران ما پس از بررسی درخواست،
                        در اسرع وقت با شما تماس خواهند گرفت تا زمان و نحوه برگزاری جلسه دمو و یا ارائه توضیحات بیشتر را با شما هماهنگ کنند.
                    </p>
                    <p>
                        توجه داشته باشید به علت امکان توسعه پذیری سیستم ساز برسا، می‌توانید نرم افزارهای آماده را سفارشی
                        سازی کنید و مطابق با نیاز سازمان آن‌ها را تغییر دهید. همچنین در صورتیکه نیاز سازمان شما در لیست نرم
                        افزارهای از قبل آماده شده نباشد، می‌توانید درخواست خود را به‌صورت پروژه‌ایی با شرکت برسا نوین رای در
                        میان بگذارید. سیستم ساز برسا قادر به تولید انواع نرم‌افزار و فرآیندهای سازمانی و اداری در کوتاه ترین
                        زمان ممکن است و می‌تواند تمام نیاز شما را برطرف نماید.
                    </p>
                </div>
               <div>
                   <h2>
                       نسخه رایگان سیستم ساز
                   </h2>
                   <p>
                       برسا نوین رای امکانی را فراهم آورده‌است که توسعه‌دهندگان بتوانند به صورت آزمایشی نسخه
                       <a href="/barsa-system-builder/trial-download" title="صفحه دانلود نسخه آزمایشی سیستم ساز">
                       نسخه رایگان سیستم ساز
                       </a>
                       را دانلود کنند تا با بیشتر امکانات سیستم ساز آشنا شوند و خود آن را مورد ارزیابی قرار دهند.

                   </p>
               </div>
            </div>
            <section class="">
                <x-box class="relative !p-6">
                    <h2 class="text-center mt-6">
                        فرم درخواست دمو
                    </h2>
                    <x-forms.demo-form id="2"/>
                    <i class="tkicon circle-texture fill-gray-300  absolute -z-10 -start-6 -top-8 hidden md:block" view-box="0 0 67 67" size="67"></i>
                    <i class="tkicon circle-texture fill-gray-300  absolute -z-10 -end-6 -bottom-8 hidden md:block" view-box="0 0 67 67" size="67"></i>
                </x-box>
            </section>
        </div>
        <div>
            <div class="bg-zinc-900 py-12">
                <div class="bg-no-repeat bg-cover bg-fixed bg-back-secondary inner-container">
                    <figure class="">
                        <figcaption class="text-center text-slate-200  text-2xl font-bold mb-1">
                            مراحل درخواست دمو نرم افزار
                        </figcaption>
                        <img src="{{'/uploads/images/pages/demo.svg'}}" alt="درخواست دمو نرم افزار" width="670" height="330" type="image/svg+xml" class="mx-auto w-11/12 h-auto" loading="lazy"  fetchPriority="low" decoding="async">
                    </figure>
                </div>
            </div>
        </div>

    </main>

</x-client-layout>
