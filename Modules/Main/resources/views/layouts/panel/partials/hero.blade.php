@if(View::hasSection('hero-start') || View::hasSection('hero-end'))

    <x-main::box class="mb-6 flex justify-between">
          <div class="flex gap-1 items-center ">
              @yield('hero-start')
          </div>
          <div class="flex items-center justify-end gap-3">
              @yield('hero-end')
          </div>
  </x-main::box>
@endif
