@if(View::hasSection('hero-start') || View::hasSection('hero-end'))
    <x-main::box class="my-6 ">
        <div class="grid gap-6 md:grid-cols-2">
            <div class="flex items-center justify-start gap-3">
                @yield('hero-start')
            </div>

            <div class="flex items-center justify-end gap-3">
                @yield('hero-end')
            </div>
        </div>
    </x-main::box>
@else
    <div class="h-24"></div>
@endif

