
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
           foreach ($data as $item){
               $labels[]=dateAdapter($item['time'] ?? [] ,'Y-m-d');
               $series[]=$item['watch_time'] ?? 0;
           }
        }
    } catch (\Exception $e) {

    }
@endphp
@push('footerScripts')
    <script>
        function minutesToHourMinute(minutes) {
            const h = Math.floor(minutes / 60);
            const m = Math.round(minutes % 60);
            return h + ':' + String(m).padStart(2, '0');
        }

        const chart = new ApexCharts(document.querySelector("#chartWatchJs"), {
            chart: {
                type: 'area',
                height: 350,
                width: '100%'
            },
            series: [{
                name: 'مدت زمان تماشا',
                data: @json($series),
            }],
            xaxis: {
                categories: @json($labels),
                tickAmount: 6, // تعداد آیتم‌های قابل نمایش
                labels: {
                    rotate: -45,
                    hideOverlappingLabels: true,
                    trim: true
                }
            },
            stroke: {
                curve: 'smooth',
                width: 1
            },
            dataLabels: {
                enabled: false
            },
            yaxis: {
                labels: {
                    formatter: function (val) {
                        return minutesToHourMinute(val);
                    }
                },
                title: {
                    text: 'ساعت : دقیقه'
                }
            },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return minutesToHourMinute(val);
                    }
                }
            }
        });

        window.addEventListener('load', () => {
            chart.render();
            chart.resize();
        });
    </script>
@endpush
<x-lareon::box>
    <h4>میزان تماشای ویدیوها در 28 روز اخیر</h4>

    <div id="chartWatchJs" class="w-full *:w-full"></div>
</x-lareon::box>
@endcan
