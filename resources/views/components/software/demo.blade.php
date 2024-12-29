{{--
            <div class="inner-container grid gap-6 lg:grid-cols-2 xl:grid-cols-3 items-center">

                <div class="lg:col-span-2 xl:col-span-1">
                    <p class="text-xl font-bold xl:pe-12 text-primary-900 leading-10">
                        افتخار می‌کنیم که خدمات ما، به استانداردهای مشتریان بزرگمان پاسخ می‌دهد. اعتماد و درخشش نام
                        بزرگتان در لیست مشتریان برسا، نقطه قوت ماست.
                    </p>
                </div>
                <div class=" rounded-lg relative overflow-hidden">
                    <div class="text-center">
                             <span class="h2 block text-center">
                                {{__('trusted by +1000 organizations')}}
                             </span>
                        <img src="/uploads/images/software/customers-icon.png" alt=" {{__('trusted by +1000 organizations')}} - {{$software->title}}"
                             width="100" height="100" class="my-6 mx-auto relative z-10"
                             fetchpriority="auto" decoding="async" loading="lazy">
                        <p class="relative z-10 text-center">
                            {{__('By providing various services and fast support, Barsa has been able to attract the opinion of a large number of organizations')}}.
                        </p>
                    </div>
                    <div class="flex justify-center">
                        <x-link.slide href="{{route('customers.index')}}" text="{{__('opinion of customers')}}" class="text-sm min-w-fit w-24 text-center"/>
                    </div>
                </div>

                <div class=" rounded-lg relative overflow-hidden">
                    <div class="">
                            <span class="h2 block text-center">
                                {{__('challenge us')}}
                            </span>
                        <img src="/uploads/images/software/challenge-icon.png"
                             alt=" {{__('book a demo')}} - {{$software->title}}" width="100" height="100" class="my-6 mx-auto relative z-10" fetchpriority="auto" decoding="async" loading="lazy">

                        <p class="relative z-10 text-center">
                            {{__('click on the button below to see all the features of the :title and to set the time of the demo',['title'=>$software->title])}}
                        </p>
                    </div>
                    <div class="flex justify-center">

                        <x-link.slide href="/demo-request" text="{{__('book a demo')}}" class="text-sm min-w-fit w-24 text-center"/>
                    </div>
                </div>
            </div>
--}}
<section class="inner-container grid md:grid-cols-2 gap-6 items-center">
    <div>
          <span class="h2 mb-3">
                {{__('challenge us')}}
          </span>
        <p>
            یک قدم تا کشف راهکار هوشمندانه برای مدیریت بهتر سازمان شما!
            <br>
            فرم روبرو را پر کنید تا کارشناسان ما در اولین فرصت با شما تماس بگیرند...
        </p>
        <img src="{{'/uploads/images/software/challenge.svg'}}" class="my-3" alt="{{__('request demo form')}}" type="image/svg+xml" width="400" height="200" fetchpriority="low" loading="lazy" decoding="async">
    </div>
    <div class="">
        <div class="border border-slate-200 rounded-lg bg-white shadow p-6">
            <h2>
                {{__('request demo form')}}
            </h2>
            <x-form::layout id="9" />
        </div>
    </div>
</section>
