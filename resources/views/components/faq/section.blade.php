@props(['faq'])
{{--FAQ--}}
@if(count($faq) )
    <section class="my-12 pt-12 pb-12 inner-container">
        <div class="p-3 grid gap-12 lg:grid-cols-3">
            <div>
                <h2 class="!mb-12">
                    {{__('your frequently question')}}
                </h2>
                <x-box class="h-fit w-full p-6 relative">
                    <h3>
                        به راهنمایی نیاز دارید؟
                    </h3>
                    <p>
                        در صورتی که سوالات شما در این برگه پاسخ داده نشده است، می‌توانید با همکاران ما تماس
                        حاصل فرمایید.
                    </p>
                    <div class="flex items-center justify-end">
                        <x-links.link-slide href="/contact-us" target="_blank" title="تماس با برسا نوین رای" text="تماس با ما"/>
                    </div>
                    <i class="tkicon circle-texture fill-gray-300 absolute -z-10 -start-8 -bottom-8"
                       view-box="0 0 67 67" size="67"></i>
                </x-box>
            </div>
            <div class="lg:col-span-2">
                <x-faq.accordion :data="$faq" active="0"/>
            </div>
        </div>
    </section>
@endif
