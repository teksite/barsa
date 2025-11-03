@php
    use Lareon\Modules\Comment\App\Models\Comment;

$comments = Comment::query()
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
    <canvas id="commentsChart"></canvas>
    <div class="mt-3">
        <a href="{{route('admin.comments.index')}}" class="text-blue-600 text-sm font-semibold">{{__('all :title',['title'=>__('comments')])}}</a>
    </div>
</x-lareon::box>

@pushonce('footerScripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpushonce
@push('footerScripts')
    <script>
        var ctx = document.getElementById('commentsChart');
        const maxValue = Math.max(...@json($confirmedData), ...@json($unconfirmedData));

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($labels),
                datasets: [
                    {
                        label: '{{ __("confirmed") }}',
                        data: @json($confirmedData),
                        backgroundColor: 'rgba(192,176,75,0.6)',
                        borderColor: 'rgb(192,190,75)',
                        borderWidth: 1
                    },
                    {
                        label: '{{ __("unconfirmed") }}',
                        data: @json($unconfirmedData),
                        backgroundColor: 'rgba(28,166,14,0.6)',
                        borderColor: 'rgb(0,106,35)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                indexAxis: 'x',
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: Math.ceil(maxValue / 5)
                        }

                    },
                    x: {
                       display: false

                    },
                },
                plugins: {
                    title: {
                        display: true,
                        text: '{{ __("comments distribution") }}'
                    }
                }
            }
        });
    </script>
@endpush
