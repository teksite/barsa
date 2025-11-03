@php
    $modules = \Teksite\Module\Facade\Module::enables();
    @endphp

<x-lareon::admin-layout>
    <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-3">

        @foreach($modules as $module)
            @php
                $module = strtolower($module);
                $path = base_path("Lareon/Modules/{$module}/Resources/views/admin/layouts/dashboard");

                $views = [];
                if (is_dir($path)) {
                    foreach (glob($path . '/*.blade.php') as $file) {
                        $viewName = pathinfo($file, PATHINFO_FILENAME); // filename without extension
                        $viewName=str_replace('.blade','',$viewName);
                        $views[] = "{$module}::admin.layouts.dashboard.{$viewName}";
                    }
                }
            @endphp

            @foreach($views as $view)
                <div>
                    @include($view)
                </div>
            @endforeach

        @endforeach

    </div>
</x-lareon::admin-layout>
