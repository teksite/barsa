@php
    $modules = \Teksite\Module\Facade\Module::enables();
    $views = [];

    $cmsPath = base_path("Lareon/CMS/resources/views/admin/layouts/dashboard");
    foreach (glob($cmsPath . '/*.blade.php') as $file) {
            $viewName = pathinfo($file, PATHINFO_FILENAME);
            $viewName=str_replace('.blade','',$viewName);
            $views[] = "lareon::admin.layouts.dashboard.{$viewName}";
    }
    foreach($modules as $module){
            $module = strtolower($module);
            $path = base_path("Lareon/Modules/{$module}/resources/views/admin/layouts/dashboard");

            if (is_dir($path)) {
                foreach (glob($path . '/*.blade.php') as $file) {
                    $viewName = pathinfo($file, PATHINFO_FILENAME); // filename without extension
                    $viewName=str_replace('.blade','',$viewName);
                    $views[] = "{$module}::admin.layouts.dashboard.{$viewName}";
                }
            }
    }
@endphp

<x-lareon::admin-layout>
    <section id="masonry" class="masonry">
        @foreach($views as $view)
            <div class="masonry-item p-3 rounded-xl border-2 border-dashed border-zinc-300">
                @include($view)
            </div>
        @endforeach
    </section>


</x-lareon::admin-layout>
