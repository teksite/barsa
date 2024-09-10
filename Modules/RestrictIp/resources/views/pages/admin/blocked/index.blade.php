<x-main::admin-creator-layout>

    @section('title' , __(':title list',['title'=>__('blocked ips')]))

    @section('header-description' , __("in this window you can see all :title and create new one", ['title'=>__('blocked ips')]))

    @section('formRoute',route('admin.blockedips.index'))

    @section('hero-end')
        <x-main::search/>
    @endsection

    @section('form')
        <h2 class="text-center">
            {{__('new :title',['title'=>__('ip')])}}
        </h2>
        <hr class="my-3">
        <div class="my-3">
            <x-main::input-label for="ip" value="{{__('ip')}}"/>
            <x-main::input-text id="ip" class="block mt-1 w-full" type="text" name="ip_address" :value="old('ip') "/>
            <x-main::input-error :messages="$errors->get('ip_address')" class="mt-2"/>
        </div>
        <div class="my-3">
            <x-main::input-label for="time" value="{{__('time')}}"/>
            <x-main::input-time id="time" class="block mt-1 w-full" type="datetime-local" name="time" :value="old('time') "/>
            <x-main::input-error :messages="$errors->get('time')" class="mt-2"/>
        </div>
    @endsection

    @section('end-column')
        <x-main::box class="lg:col-span-2">
            <h2 class="text-center">
                {{__('list')}}
            </h2>
            <hr class="my-3">
            <x-main::table :header="['id'=>'#','ip_address'=>__('ip') ,'attempt'=>__('attempt') ,'attempt times'=>__('attempt times') ,'until'=>__('until'),]">
                @if($blockedIps->count())
                    @foreach($blockedIps as $blockedip)
                        <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                            <td class="p-3">{{$blockedIps->firstItem() + $loop->index}}</td>
                            <td class="p-3">{{$blockedip->ip_address}}</td>
                            <td class="p-3">{{$blockedip->attempt}}</td>
                            <td class="p-3 flex items-center">{{$blockedip->attempt_times}}
                                <span class="text-xs">({{(integer)$blockedip->attempt_times * (integer)$blockedip->attempt}})</span></td>
                            <td class="p-3">{{$blockedip->time}}</td>
                            <td class="p-3">
                                <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                    @can('app-setting')
                                        <x-main::link-delete :route="route('admin.blockedips.destroy',$blockedip)" title="{{$blockedip->ip_address}}"/>
                                    @endcan
                                </div>
                            </td>

                        </tr>

                    @endforeach
                @else
                    <tr>
                        <td colspan="6" class="p-3">
                            <p class="text-center">
                                {{__('no item has been found')}}
                            </p>
                        </td>
                    </tr>
                @endif
                @if($blockedIps?->links())
                    <x-slot:foot>
                        <tr>
                            <td colspan="4" class="p-3">
                                {{$blockedIps->appends($_GET)->links()}}
                            </td>
                        </tr>
                    </x-slot:foot>
                @endif
            </x-main::table>
        </x-main::box>
        <x-main::box class="lg:col-span-2">
            <x-main::table :header="['#',__('ip')]">
                    @foreach(config('restrictip.black') as $blockedIp)
                        <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                            <td class="p-3">{{$loop->index + 1 }}</td>
                            <td class="p-3">{{is_array($blockedIp) ? $blockedIp[0]. ' - ' .$blockedIp[1]: $blockedIp}}</td>
                        </tr>
                    @endforeach
            </x-main::table>
        </x-main::box>
    @endsection

</x-main::admin-creator-layout>
