@php
    use Lareon\Modules\Employment\App\Models\VacancyApplication;
    $stats = VacancyApplication::query()
        ->selectRaw('
            COUNT(*) as total,
            SUM(result = "2") as rejected,
            SUM(result IN ("3","4")) as accepted,
            SUM(result = "1") as pending
        ')
        ->first();
@endphp

@pushonce('footerScripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpushonce
@push('footerScripts')
    <script>
        var ctx = document.getElementById('employmentChart');

        new Chart(ctx, {
            type: 'polarArea',
            data: {
                labels: [
                    '{{ __("accepted") }}',
                    '{{ __("rejected") }}',
                    '{{ __("pending") }}'
                ],
                datasets: [{
                    data: [{{ $stats->accepted }}, {{ $stats->rejected }}, {{ $stats->pending }}],
                    backgroundColor: [
                        'rgba(49,207,0,0.6)',
                        'rgba(255,0,54,0.6)',
                        'rgba(255, 206, 86, 0.6)'
                    ],
                    borderColor: [
                        'rgb(0,76,0)',
                        'rgb(143,0,32)',
                        'rgba(255, 206, 86, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,

                plugins: {
                    title: {
                        display: true,
                        text: '{{ __("applications") }}: ({{$stats->total}})'
                    },
                    tooltip: {
                        enabled: true
                    },
                    legend: {
                        display: false,
                        position: 'right'
                    }
                },
                scales: {
                    r: {
                        suggestedMax: {{ $stats->total }} // حداکثر مقدار همان total
                    }
                }
            }
        });
    </script>
@endpush

<x-lareon::box>
    <span class="h4 text-center block font-bold block">{{__('employment')}}</span>
    <canvas id="employmentChart" height="150"></canvas>
    <div class="mt-3">
        <a href="{{route('admin.employments.applications.index')}}"
           class="text-blue-600 text-sm font-semibold">{{__('all :title',['title'=>__('applications')])}}</a>
    </div>
</x-lareon::box>
