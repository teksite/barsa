<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.platform.pages.edit',$page)}}</x-slot>
    <x-banner.small :title="$page->title" :breadcrumb="$page->breadcrumb()" description="{{$page->motto}}"/>
    <main id="page-content">
        <section class="my-24">
            @if($page->introduction)
                <div class="inner-container mb-12">
                    {!! $page->introduction !!}
                </div>
            @endif
            @if($page->body)
                <div class="inner-container mb-12">
                    {!! $page->body !!}
                </div>
            @endif
            @isset($extra['plugins'])
                <div class="inner-container mb-12">
                    @isset($extra['plugins']['title'])
                        <h2>
                            {{$extra['plugins']['title']}}
                        </h2>
                        {!! $extra['plugins']['content'] ?? '' !!}
                    @endisset
                    <ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 mt-12">
                        @foreach($extra['plugins']['items'] ?? [] as $module)

                            <li x-data="{show : false}">
                                <x-box :text="__('visit description')" role="button" title="{{__('show')}}"
                                       aria-controls="open-module-{{$loop->index}}"
                                       x-on:click.prevent="show=true;$dispatch('open-modal', 'open-module-{{$loop->index}}')"
                                       class="pluginBtn group h-full flex flex-col gap-1 items-center justify-between relative !p-0 overflow-hidden cursor-pointer transition-all duration-150 ease-linear hover:shadow-sm"
                                       x-bind:aria-expanded="show" aria-controls="open-module-{{$loop->index}}">
                                    <div class="aspect-3/2 overflow-hidden ">
                                        <img src="{{$module['image']}}" alt="{{$module['title']}}"
                                             width="450" height="300" loading="lazy" decoding="async"
                                             fetchPriority="low"
                                             class="aspect-3/2 w-full group-hover:scale-125  transition-all duration-150 ease-linear">
                                    </div>

                                    <span class="p !text-center !text-sm !my-0 mx-auto inline-block p-3">
                                           {{$module['title']}}
                                       </span>
                                </x-box>
                                <x-modal name="open-module-{{$loop->index}}" id="open-module-{{$loop->index}}" x-data=""
                                         maxWidth="3xl">
                                    <section>
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-6">
                                                <img src="{{$module['icon']}}" alt="" width="75" height="75">
                                                <h3 class="text-center !mb-0">
                                                    {{$module['title']}}
                                                </h3>
                                            </div>
                                        </div>
                                        <hr class="w-full border-slate-300">
                                        <div class="p-6 grid gap-12 md:grid-cols-2 items-center">
                                            <p class="text-sm !leading-8">
                                                {!! $module['content'] !!}
                                            </p>
                                            <div>
                                                @if(isset($module['video']) || isset($module['script']))
                                                    {!! $module['script'] ?? "<video src='".$module['video']."' id='video-plugin-".$loop->index."'
                                                               poster='".$module['image']."' preload='auto' loop='loop'
                                                               width='600' height='600' class='w-full h-auto'></video>
                                                   " !!}

                                                @else
                                                    <img src="{{$module['image']}}" alt="{{$module['title']}}"
                                                         width="450" height="300" loading="lazy" decoding="async"
                                                         fetchPriority="low"
                                                         class="aspect-3/2 w-full group-hover:scale-125  transition-all duration-150 ease-linear">
                                                @endisset
                                            </div>
                                        </div>
                                        <div class="flex gap-3 items-center">
                                            <hr class="w-full border-slate-300">
                                            <div class="flex gap-3 items-center justify-end">
                                                <a href="/"
                                                   class="rounded-lg bg-red-300 stroke-red-950 p-1 shadow-md hover:stroke-white hover:bg-red-900"
                                                   title="تماس تلفنی با برسا">
                                                    <i class="tkicon fill-none" size="20" data-icon="phone"></i>
                                                </a>
                                                <a href="/"
                                                   class="rounded-lg bg-blue-300 stroke-blue-950 p-1 shadow-md hover:stroke-white hover:bg-blue-900"
                                                   title="درخواست دمو">
                                                    <i class="tkicon fill-none" size="20" data-icon="present"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </section>
                                </x-modal>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endisset
        </section>
        <div class="bg-zinc-100 py-24 mt-24">
            <x-software.demo :pageTitle="$page->title"/>
        </div>
        <x-faq.section :faq="$page->faq ?? []"/>
    </main>
    @push('footerScripts')
        <script>
            const pluginBtnEls = document.querySelectorAll('.pluginBtn');
            if (pluginBtnEls.length) {
                const videoEls = document.querySelectorAll('video')
                pluginBtnEls.forEach(pluginBtn => {
                    pluginBtn.addEventListener('click', e => {
                        e.preventDefault();
                        const modalId = pluginBtn.getAttribute('aria-controls');
                        const modalEl = document.getElementById(modalId);
                        const videoEl = modalEl.querySelector('video');
                        videoEls.forEach(video => {
                            video.pause();
                        });
                        videoEl.play();
                    })
                })
            }
        </script>

    @endpush

</x-client-layout>

