<aside class="z-50 fixed inset-y-0 start-0 translate-x-full lg:hidden w-full p-0 overflow-hidden transition-all duration-200 ease-in-out border-0 max-w-72 rounded-e-2xl"
       :class="{'translate-x-0 ': sidebar ,  'translate-x-full ' : !sidebar}"
       id="aside-header-menu">
    <div class="flex flex-col w-full bg-slate-50 rounded-e-lg shadow-xl h-full">
        <div class="relative flex gap-3 items-center justify-start min-h-fit h-fit px-3 py-1">
            <div class="w-20 h-auto">
                <x-logo-project class=""/>
            </div>
            <span class="flex flex-col gap-1 text-gray-900 font-bold text-menu">
                <span>{{__(config('app.name'))}}</span>
            </span>
            <button  @click="sidebar=false" type="button" role="button"  class="absolute top-1 end-1 rounded-lg border border-slate-400 p-1"
                     aria-controls="aside-header-menu" x-bind:aria-expanded="sidebar" title="{{__('close menu')}}" >
                <i class="tkicon fill-none stroke-black" data-icon="cross" size="16" stroke-width="2"></i>
            </button>
        </div>
        <hr class="h-px mt-0 bg-transparent bg-gradient-to-r from-transparent via-black/40 to-transparent">

       <nav class="py-3 ps-3 h-full overflow-y-scroll">
           <x-menus.accordion.menu menu="header-menu-mobile"/>
       </nav>

        <div class="min-h-fit h-fit px-3 pt-1 pb-3 mt-auto mb-0">
            <hr class="h-px mt-0 mb-3 bg-transparent bg-gradient-to-r from-transparent via-black/40 to-transparent">
            <a href="/demo-request" id="aside-header-cta" title="{{__('request a time for demo')}}"  class="rounded-lg px-3 py-2 font-bold flex items-center justify-center text-xs transition-all duration-150 ease-linear bg-primary-900 hover:bg-primary-950 text-gray-200 gap-1">
                <i class="tkicon present fill-none stroke-current"></i>
                <span class="">
                {{__('request demo')}}
            </span>
            </a>
        </div>
    </div>
</aside>

