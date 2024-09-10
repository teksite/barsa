<x-main::admin-layout>
    @section('title' , __(':title list',['title'=>__('sent emails')]))
    @section('header-description' , __("in this window you can see all :title", ['title'=>__('sent emails')]))

    @section('hero-start')
        @can('permission-create')
            <x-main::link-header :title="__('sending new email')"
                                 :href="route('admin.newsletters.send.create')"/>
        @endcan
    @endsection
    @section('hero-end')
        <x-main::search/>
    @endsection

    <x-main::box>
        <x-main::table
            :header="['id'=>'#', 'progress','total_jobs'=>'total','pending_jobs'=>'pending','failed_jobs'=>'failed','created_at'=>'created at','finished_at'=>'finished at', 'cancelled_at'=>'cancelled at',]">
            @if($batchJobs->count())
                @foreach($batchJobs as $batchJob)
                    @php($job=\Illuminate\Support\Facades\Bus::findBatch($batchJob->id))
                    <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                        <td class="p-3">{{$batchJobs->firstItem() + $loop->index}}</td>
                        <td class="p-3 text-right {{$job->progress()==0 ?'text-red-900' : ($job->progress() > 0 && $job->progress() < 100 ? 'text-yellow-600' : 'text-green-700')}}"
                            dir="ltr">{{$job->progress()}}%
                        </td>
                        <td class="p-3">{{$job->totalJobs}}</td>
                        <td class="p-3">{{$job->pendingJobs}}</td>
                        <td class="p-3">{{$job->failedJobs}}</td>
                        <td class="p-3 text-right" dir="ltr">{{dateAdapter($job->createdAt)}}</td>
                        <td class="p-3 text-right" dir="ltr">{{dateAdapter($job->finishedAt)}}</td>
                        <td class="p-3 text-right" dir="ltr">{{dateAdapter($job->cancelledAt)}}</td>
                        <td class="p-3">
                            <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                    @if($job->failedJobs > 0)
                                        <x-newsletter::link-refresh :route="route('admin.newsletters.send.update' , $job->id)"/>
                                    @endif
                                    @if(!$job->finishedAt && !$job->cancelledAt)
                                        <x-newsletter::link-cancel :route="route('admin.newsletters.send.destroy' , $job->id)"/>
                                    @endif
                            </div>
                        </td>
                    </tr>
                @endforeach

                @if($batchJobs?->links())
                    <x-slot:foot>
                        <tr>
                            <td colspan="4" class="p-3">
                                {{$batchJobs->appends($_GET)->links()}}
                            </td>
                        </tr>
                    </x-slot:foot>
                @endif
            @else
                <tr>
                    <td colspan="6" class="p-3">
                        <p class="text-center">
                            {{__('no item has been found')}}
                        </p>
                    </td>
                </tr>
            @endif
        </x-main::table>
    </x-main::box>
</x-main::admin-layout>
