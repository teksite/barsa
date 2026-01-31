@can('admin.info.read')
    @php
        $expired_at = null;
        $credit = 0;
        $daysDiff = null;
        $creditDiff = null;
        $expireClass = 'text-zinc-900';
        $creditClass = 'text-zinc-900';

        try {
            $response = \Illuminate\Support\Facades\Http::get('https://api.kavenegar.com/v1/6E31756F507370506E314C61756B4143564576796739744E504E6F6F5A6B6A71/account/info.json');

            if ($response->successful()) {
                $data = $response->json();

                if (!empty($data['entries'])) {
                    $entries = $data['entries'];
                    if (!empty($entries['remaincredit'])) {

                        $credit = $entries['remaincredit'];
                        if ($credit < 500000) {
                           $creditClass = 'text-red-600';
                        } elseif ($credit < 1000000) {
                            $creditClass = 'text-yellow-600';
                        } else {
                          $creditClass = 'text-green-600';
                        }
                    }

                    if (!empty($entries['expiredate'])) {
                        $expired_at = \Illuminate\Support\Carbon::createFromTimestamp($entries['expiredate']);
                        $daysDiff = $expired_at->diff(now())->days;

                        if ($daysDiff < 10) {
                            $expireClass = 'text-red-600';
                        } elseif ($daysDiff < 30) {
                            $expireClass = 'text-yellow-600';
                        } else {
                            $expireClass = 'text-green-600';
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            $expired_at = null;
            $credit = null;
        }
    @endphp

    <x-lareon::box>
        <div class="flex items-center gap-1">
            <div>
                <img src="https://kavenegar.com/images/logo.svg" alt="kavenegar logo" fetchpriority="low" decoding="async" loading="lazy" width="50" height="50">
            </div>
            <div>
                <h4>کاوه نگار</h4>
                <ul>
                    <li>
                        <span>{{ __('credit') }}: </span>
                        <span class="font-bold {{$creditClass}}" dir="ltr">
                {{$credit ? number_format($credit) : '-' }}
            </span>
                    </li>
                    <li>
                        <span>{{ __('expired at') }}: </span>
                        <span class="font-bold {{ $expireClass }}" dir="ltr">
                {{ $expired_at ? dateAdapter($expired_at->format('Y-m-d'),'Y-m-d') : __('unknown') }}
            </span>
                    </li>
                </ul>
            </div>
        </div>
</x-lareon::box>
@endcan
