@props(['catalog'=>null ,'default'=>true ,'title'=>null])
<section class="bg-zinc-900">
    <div class="bg-no-repeat bg-cover bg-fixed bg-theme-4 py-24">
        <div class="grid gap-12 xl:grid-cols-2 items-center w-11/12 mx-auto">
            <div>
                <span class="text-slate-200  text-xl md:text-3xl font-bold mb-3 block">
                @if($title)
                        {{__('need more information about :title?',['title'=>$title])}}
                    @else
                        {{__('need more information?')}}
                @endif
                </span>
                <p class="w-full text-zinc-50 !mb-0">
                   {{__('for more information, you can download the brochures on the right or schedule a demo at your convenience')}}
                </p>
                <a href="/demo-request"
                   class="text-zinc-50 border-zinc-300 border-2  rounded-lg px-3 py-1 inline-block my-12 hover:text-zinc-900 hover:bg-zinc-200">
                   {{__('request demo')}}
                </a>

            </div>
            <div class="lg:col-span-2 xl:col-span-1">
                <div class="flex flex-col md:flex-row gap-12 justify-evenly items-center">
                    <x-catalog.book :catalog="$catalog"/>
                    <x-catalog.book :catalog="1"/>
                </div>
            </div>
        </div>
    </div>
</section>
