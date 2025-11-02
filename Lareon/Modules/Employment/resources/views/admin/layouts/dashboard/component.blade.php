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
        const ctx = document.getElementById('employmentChart');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: [
                    '{{ __("total") }}',
                    '{{ __("accepted") }}',
                    '{{ __("rejected") }}',
                    '{{ __("pending") }}'
                ],
                datasets: [{
                    label: '{{ __("applications") }}',
                    data: [{{ $stats->total }}, {{ $stats->accepted }}, {{ $stats->rejected }}, {{ $stats->pending }}],
                    backgroundColor: [
                        'rgba(54, 162, 235, 0.6)',   // total
                        'rgba(75, 192, 75, 0.6)',    // accepted
                        'rgba(255, 99, 132, 0.6)',   // rejected
                        'rgba(255, 206, 86, 0.6)'     // pending
                    ],
                    borderColor: [
                        'rgba(54, 162, 235, 1)',
                        'rgba(75, 192, 75, 1)',
                        'rgba(255, 99, 132, 1)',
                        'rgba(255, 206, 86, 1)'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                scales: {
                    x: {
                        beginAtZero: true,
                        max: {{ $stats->total }}
                    }
                },
                plugins: {
                    title: {
                        display: true,
                        text: '{{ __("applications") }}'
                    },
                    tooltip: {
                        enabled: true
                    },
                    legend: {
                        display: false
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
        <a href="{{route('admin.employments.applications.index')}}" class="text-blue-600 text-sm font-semibold">{{__('all :title',['title'=>__('applications')])}}</a>
    </div>
</x-lareon::box>
