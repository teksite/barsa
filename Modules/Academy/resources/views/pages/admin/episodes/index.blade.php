<x-main::admin-layout>
    @section('title' , __(':title list',['title'=>__('episodes')]))
    @section('header-description' , __("in this window you can see all :title", ['title'=>__('episodes')]))

    @section('hero-start')
        @can('course-delete')
            <x-main::link-trash :route="route('admin.episodes.trash.index')" :count="$trashCount"/>
        @endcan

    @endsection

    @section('hero-end')
        <x-main::search/>
    @endsection

    <x-main::box>
        <x-main::table
            :header="['id'=>'#',__('featured image'),'title'=>__('title'),'duration'=>__('time'),'course_id'=>__('course'),__('chapter'),]">
            @if($episodes->count())
                @foreach($episodes as $episode)
                    <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                        <td class="p-3">{{$episodes->firstItem() + $loop->index}}</td>
                        <td class="p-3">
                            <img width="50" src="{{$episode->featured_image}}"
                                 alt="{{__('featured image')}} {{$episode->title}}" loading="lazy" decoding="async"
                                 fetchPriority="low">
                        </td>
                        <td class="p-3">{{$episode->title}}</td>
                        <td class="p-3 text-xs text-center" dir="ltr">
                            {{$episode->duration}}
                            <br>
                            {{$episode->duration ? convertSeconds($episode->duration ,'string') : '-'}}
                        </td>
                        <td class="p-3 text-xs">{{$episode?->course?->title ?? '-'}}</td>
                        <td class="p-3 text-xs">{{$episode?->chapter?->title ?? '-'}}</td>
                        <td>
                            @if($episode->duration == "0")
                            @php($rand=rand(10000 , 90000))
                            <video src="{{$episode->downloadable}}" width="100" height="75" controls class="videos"
                                   target="ss{{$rand}}" preload="metadata"></video>
                            <input type="text" name="episode[{{$episode->id}}]" id="ss{{$rand}}">
                            @endif

                        </td>
                        <td class="p-3">
                            <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                <x-main::link-show :route="route('admin.episodes.show' , $episode)"
                                                   title="{{$episode->name}}"/>
                                @can('course-edit')
                                    <x-main::link-edit :route="route('admin.episodes.edit' ,$episode)"
                                                       title="{{$episode->name}}"/>
                                @endcan
                                @can('course-delete')
                                    <x-main::link-delete :route="route('admin.episodes.destroy' , $episode)"
                                                         title="{{$episode->name}}"/>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="8" class="p-3">
                        <p class="text-center">
                            {{__('no item has been found')}}
                        </p>
                    </td>
                </tr>
            @endif
            @if($episodes?->links())
                <x-slot:foot>
                    <tr>
                        <td colspan="8" class="p-3">
                            {{$episodes->appends($_GET)->links()}}
                        </td>
                    </tr>
                </x-slot:foot>
            @endif
        </x-main::table>
    </x-main::box>


</x-main::admin-layout>
