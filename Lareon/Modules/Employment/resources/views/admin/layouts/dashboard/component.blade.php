@can('admin.vacancy.read')
@php
    $stats = \Lareon\Modules\Employment\App\Models\VacancyApplication::query()
        ->selectRaw('
            COUNT(*) as total,
            SUM(result = "2") as rejected,
            SUM(result IN ("3","4")) as accepted,
            SUM(result = "1") as pending
        ')
        ->first();

    $labels = [
        __('accepted'),
        __('rejected'),
        __('pending'),
    ];

    $data = [
        (int) $stats->accepted,
        (int) $stats->rejected,
        (int) $stats->pending,
    ];
@endphp
@push('footerScripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const options = {
                chart: {
                    type: 'polarArea',
                    height: 350,
                },
                series: @json($data),
                labels: @json($labels),
                colors: ['#22c55e', '#ff0101', '#9c6710'], // Base colors

                fill: {
                    type: 'gradient',
                    gradient: {
                        shade: 'light',
                        shadeIntensity: 0.4,
                        type: 'diagonal1', // vertical | horizontal | diagonal1 | diagonal2
                        opacityFrom: 0.6,
                        opacityTo: 1,
                        stops: [0, 90, 100]
                    }
                },

                stroke: {
                    colors: ['#ffffff']
                },


                legend: {
                    position: 'bottom'
                },

                tooltip: {
                    y: {
                        formatter: (value) => value
                    }
                },

                title: {
                    text: '{{ __("applications") }} ({{ $stats->total }})',
                    align: 'center'
                },

                responsive: [{
                    breakpoint: 480,
                    options: {
                        chart: {
                            height: 280
                        },
                        legend: {
                            position: 'bottom'
                        }
                    }
                }]
            };

            const chart = new ApexCharts(document.querySelector("#employmentChart"), options);
            window.addEventListener('load', () => {
                chart.render();
                chart.resize();
            });
        });
    </script>
@endpush

<x-lareon::box>
    <span class="h4 text-center block font-bold">{{ __('employment') }}</span>

    <div id="employmentChart" class="w-full"></div>

    <div class="mt-3">
        @if($stats->pending  > 0)
            <div class="flex items-center gap-3 mb-3">
                <span>{{__('pending')}}:</span>
                <span class=" font-bold text-red-600 text-sm">{{$stats->pending ?? 0}}</span>
            </div>
        @endif
    <a href="{{ route('admin.employments.applications.index') }}"
       class="text-blue-600 text-sm font-semibold">
        {{ __('all :title', ['title' => __('applications')]) }}
    </a>
    </div>
</x-lareon::box>
@endcan
