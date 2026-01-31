@can('admin.info.read')
    @php
        $items=[
             'barsa'=>[
               [
               'service'=>'دامنه barsasoft.com',
                'expired at'=>'2026-08-23',
                'provider'=>'parsdata.com'
                ],
               [
               'service'=>'دامنه barsasoft.ir',
             'expired at'=>'2026-08-23',
                'provider'=>'parsdata.com'
                ],
               [
               'service'=>'دامنه barsa.ir',
             'expired at'=>'2026-08-23',
                'provider'=>'parsdata.com'
                ],
               [
               'service'=>'Host 10000MB',
             'expired at'=>'2026-06-20',
                'provider'=>'bertina.ir'
                ],
               [
               'service'=>'Certum DVWildcard SSL Certificate ',
             'expired at'=>'2026-06-24',
                'provider'=>'bertina.ir'
                ],
           ],
           'tinak'=>[
               [
               'service'=>'دامنه tinaksoft.com',
                'expired at'=>'2026-06-02',
                'provider'=>'netafraz.com'
                ],
               [
               'service'=>'دامنه tinaksoft.org',
                'expired at'=>'2026-06-02',
                'provider'=>'netafraz.com'
                ],
               [
               'service'=>'host',
                'expired at'=>'2026-09-13',
                'provider'=>'azaronline.com'
                ],

        ],
           'humanix'=>[
               [
                'service'=>'دامنه humanix.ir',
                'expired at'=>'2027-03-09',
                'provider'=>'netafraz.com'
                ],
                 [
               'service'=>'humanix.info',
                'expired at'=>'2027-03-09',
                'provider'=>'netafraz.com'
                ],
                 [
               'service'=>'host 2000MB - IRCPLinux4',
                'expired at'=>'2026-09-03',
                'provider'=>'bertina.ir'
                ],
                  [
               'service'=>'Certum DV SSL Certificate',
                'expired at'=>'2026-08-27',
                'provider'=>'bertina.ir'
                ],

        ],
        ];
    @endphp
    <div class="space-y-3">
        @foreach($items as $name =>$details)
            <x-lareon::box x-data="{ open: false }">
                <button class="block w-full px-3 py-2 border border-zinc-300 rounded-xl" role="button" x-on:click="open = ! open">
                    <h4>{{$name}}</h4>
                </button>
                <div x-show="open" x-cloak>
                    @foreach($details as $detail)
                        @php
                            $expired_at = Carbon\Carbon::make($detail['expired at']);
                            $daysDiff = $expired_at->diff(now())->days;

                            if ($daysDiff < 10) {
                                $expireClass = 'text-red-600';
                            } elseif ($daysDiff < 20) {
                                $expireClass = 'text-yellow-600';
                            } else {
                                $expireClass = 'text-green-600';
                        }
                        @endphp

                        <ul>
                            <li>
                                <span>{{__('service')}}: </span>
                                <span>{{$detail['service']}}</span>

                            </li>
                            <li>
                                <span>{{__('expired at')}}: </span>
                                <span class="font-bold {{$expireClass}}" dir="ltr">{{dateAdapter($detail['expired at'] ?? null ,'Y-m-d')}}</span>
                            </li>
                            <li>
                                <span>{{__('provider')}}: </span>
                                <span>{{$detail['provider']}}</span>
                            </li>
                        </ul>
                        <hr class="my-3">
                    @endforeach
                </div>
            </x-lareon::box>

        @endforeach
    </div>
@endcan
