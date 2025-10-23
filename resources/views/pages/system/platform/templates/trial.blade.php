<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.platform.pages.edit',$page)}}</x-slot>

    <main id="page-content">

        {{--Header--}}
        <header class="relative z-0  mx-auto">
            <div class="bg-no-repeat bg-center bg-cover bg-theme-5">
                <div class="mx-auto w-11/12">
                    <div class="flex flex-col items-center justify-center  min-h-screen-1/2 gap-6">
                        <h1 class="text-primary-950 text-center text-3xl md:text-5xl xl:text-7xl text-bold lg:w-1/2 lg:mx-auto">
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
                    {!! $page->introduction !!}
                    <div class="mt-6">
                        <a rel="nofollow" href="{{\Illuminate\Support\Facades\URL::temporarySignedRoute('files.download',now()->addDay(), ['file'=>'systemsaz-setup.zip'])}}"
                           class="inline-flex gap-3 items-center hover:bg-primary-900 text-primary-900 border border-primary-900 hover:text-gray-200 font-semibold px-6 py-3 rounded-lg text-sm">
                            <i class="tkicon stroke-current fill-none" data-icon="download" size="20"></i>

                            {{__('download :title' ,['title'=>__('trial version')])}}
                        </a>
                        <p class="text-red-900 font-sm font-bold mt-3">
                          لطفا در هنگام نصب این نرم افزار به اینترنت متصل باشید و از ip ایرانی استفاده کنید
                        </p>
                    </div>
                </div>
                <div class="">
                    <img src="/uploads/images/software/platform/demo-trial.gif"
                         alt="نسخه آموزشی سیستم ساز برسا نوین رای" width="600" height="380"
                         class="w-full h-auto mx-auto" loading="lazy" fetchpriority="high" decoding="sync">
                </div>
            </div>
        </section>
        <section class="inner-container mb-24">
            @isset($extra['features'])
                <div>
                    <h2 class="">
                        {{$extra['features']['title'] ?? ''}}
                    </h2>
                    {!! $extra['features']['body'] ?? '' !!}
                </div>
            @endisset
            @isset($extra['table'])
                <table class="rounded-lg overflow-hidden my-12 mx-auto mb-12">
                    <thead>
                    <tr class="px-6 py-3">
                        @foreach($extra['table']['titles'] as $title)
                            <th class="text-center border-b border-slate-200 px-6 py-3  {{$loop->iteration === 2 ? 'text-white bg-slate-500' :''}} {{$loop->iteration === 3  ? 'bg-secondary-500 text-gray-200' :''}}">
                                {{$title}}
                            </th>
                        @endforeach
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($extra['table']['options'] as $tr)
                        <tr>
                            @foreach($tr as $td)
                                <td class="text-center border-b border-slate-200 px-6 py-3 {{$loop->iteration === 2 ? ' text-white bg-slate-500' :''}} {{$loop->iteration === 3  ? 'bg-secondary-500 text-gray-200' :''}}">
                                    <i class="tkicon fill-none stroke-white mx-auto" stroke-width="2"
                                       data-icon="{{$td}}" size="18">{{$td}}</i>
                                </td>
                            @endforeach
                        </tr>
                    @endforeach

                    </tbody>
                </table>
            @endisset
            <search class="grid md:grid-cols-2 gap-6 items-center py-24">
                <div>
                    <div class="mb-6">
                        {!! $page->body !!}
                    </div>
                    <a rel="nofollow" href="{{\Illuminate\Support\Facades\URL::temporarySignedRoute('files.download',now()->addDay(), ['file'=>'systemsaz-setup.zip'])}}"
                       class="inline-flex items-center gap-3 bg-primary-950 hover:bg-primary-900 border border-primary-900 text-gray-200 font-semibold px-6 py-3 rounded-lg text-sm">
                        <i class="tkicon stroke-current fill-none" data-icon="download" size="20"></i>
                        {{__('download :title' ,['title'=>__('trial version')])}}
                    </a>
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
            @isset($extra['videos'])
            <div class="grid gap-6 lg:grid-cols-3 p-3">
                @foreach($extra['videos'] as $item)
                <x-box class="flex flex-col text-center !p-0">

                    <video id="episode-video-{{$loop->iteration}}" class="video-js aspect-video block w-full h-auto" controls data-saver="false">
                        <source src="{{$item['video']}}" type="application/x-mpegURL">
                        <p class="vjs-no-js">
                            {{__('active your JavaScript in your browser')}}
                        </p>
                    </video>
                    <span class="w-full h5 my-3 mx-auto text-center block">{{$item['title']}}</span>
                </x-box>
                @endforeach
            </div>
            @endisset
        </section>

        {{--FAQ--}}
        @if(isset($extra['faq']) && count($extra['faq']))
            <x-faq.section :faq="$extra['faq']"/>
        @endif

    </main>
</x-client-layout>
