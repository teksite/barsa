
@can('admin.info.read')

    @php
    $expired_at = null;
    $credit = 0;
    $daysDiff = null;
    $creditDiff = null;
    $expireClass = 'text-zinc-900';
    $creditClass = 'text-zinc-900';
    $series=[];
    $labels=[];
    try {
       $response = Http::withHeaders([
           'Content-Type' => 'application/json',
           'Accept' => 'application/json',
           'Authorization' => 'apikey 80f62731-fb12-527f-b33c-1e283d558a20',
      ])->withBody(json_encode([
          "period" => "1m",
          "interval" => "daily",
          "order_by" => [
              "name" => "time"
          ],
          "timezone" => "Asia/Tehran"
      ]), 'application/json')->send('GET', 'https://napi.arvancloud.ir/vod/2.0/analytics/watch-time');

        if ($response->successful()) {
            $parsedData=$response->json();
            $data=$parsedData['data']??[];

            $series = array_column($data, 'watch_time') ?? [];
            $labels = array_column($data, 'time') ?? [];
        }
    } catch (\Exception $e) {

    }
@endphp
@push('footerScripts')
    <script>
        const chart = new ApexCharts(document.querySelector("#chartWatchJs"), {
            chart: {
                type: 'area',
                height: 350,
                width:'100%'
            },
            series: [{
                name: 'Watch Time',
                data: @json($series),
            }],
            xaxis: {
                categories: @json($labels),
                type: 'datetime',
            },
            stroke: {
                curve: 'smooth',
                width:1
            },
            yaxis: {
                title: {
                    text: '{{__('minute')}}'
                }
            },
            dataLabels: {
                enabled: false
            },
        });

        chart.render();
    </script>
@endpush
<x-lareon::box>
    <h4>میزان تماشای ویدیوها در 28 روز اخیر</h4>

    <div id="chartWatchJs" class="w-full *:w-full"></div>
</x-lareon::box>
@endcan
