@can('admin.comment.read')
@php
    $comments = \Lareon\Modules\Comment\App\Models\Comment::query()
       ->selectRaw('model_type, model_id,
                 COUNT(*) as total,
                 SUM(CASE WHEN confirmed = 1 THEN 1 ELSE 0 END) as confirmed_count,
                 SUM(CASE WHEN confirmed = 0 THEN 1 ELSE 0 END) as unconfirmed_count')
        ->groupBy('model_type', 'model_id')
        ->orderByDesc('total')
        ->take(10)
        ->with('model:id,title')
        ->get();

    $labels = $comments->map(fn($c) => $c->model?->title ?? "Page {$c->model_id}");
    $confirmedData = $comments->pluck('confirmed_count');
    $unconfirmedData = $comments->pluck('unconfirmed_count');
@endphp

<x-lareon::box>
    <div id="commentsChart" class="w-full"></div>
    <div class="mt-3">
        <a href="{{ route('admin.comments.index') }}"
           class="text-blue-600 text-sm font-semibold">{{ __('all :title', ['title' => __('comments')]) }}</a>
    </div>
</x-lareon::box>

@push('footerScripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {

            const labels = @json($labels);
            const confirmedData = @json($confirmedData);
            const unconfirmedData = @json($unconfirmedData);

            const options = {
                chart: {
                    type: 'bar',
                    height: 350,
                    width:'100%',
                    toolbar: { show: false }
                },
                series: [
                    {
                        name: "{{ __('confirmed') }}",
                        data: confirmedData
                    },
                    {
                        name: "{{ __('unconfirmed') }}",
                        data: unconfirmedData
                    }
                ],

                xaxis: {
                    categories: labels,
                    labels: { show: false } // همانند Chart.js که X مخفی بود
                },
                yaxis: {
                    labels: {
                        formatter: (val) => Math.floor(val)
                    }
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        borderRadius: 4,
                        columnWidth: "45%"
                    }
                },
                colors: ["#119f00","#fddc00"],


                dataLabels: { enabled: false },
                legend: { position: 'top' },
                title: {
                    text: "{{ __('comments distribution') }}",
                    align: "left"
                }
            };

            const chart =new ApexCharts(document.querySelector("#commentsChart"), options);

            window.addEventListener('load', () => {
                chart.render();
                chart.resize();
            });
        });
    </script>
@endpush
@endcan
