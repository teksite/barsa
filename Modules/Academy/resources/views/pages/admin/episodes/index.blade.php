<x-main::admin-list-layout>
    @section('title' , __(':title list',['title'=>__('episodes')]))
    @section('header-description' , __("in this window you can see all :title", ['title'=>__('episodes')]))

    @section('hero-start-section')
        @can('course-delete')
            <x-main::link.trash :route="route('admin.academy.episodes.trash.index')" count="{{$trashCount}}"/>
        @endcan
    @endsection
    @section('hero-end-section')
        <x-main::search/>
    @endsection
    @section('main')
        <x-main::box>
            <x-main::table :header="['id'=>'#','image' ,'title'=>'title','course' ,'status'=>'status','created_at'=>'created at','published_at'=>'published at',]">
                @if($episodes->count())
                    @foreach($episodes as $key=>$episode)
                        <tr class="group hover:bg-slate-100">
                            <td class="p-3">{{$episodes->firstItem() + $key}}</td>
                            <td class="p-3"><img src="{{$episode->featured_image}}" alt="{{$episode->title}}" width="150" height="50"></td>
                            <td class="p-3">{{$episode->title}}</td>
                            <td class="p-3">{{$episode->course->title ?? '---'}}</td>
                            <td class="p-3">{{__($episode->status->value)}}</td>
                            <td class="p-3">{{$episode->created_at}}</td>
                            <td class="p-3">{{$episode->published_at}}</td>
                            <td class="p-3">
                                <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                    @can('course-edit')
                                    <x-main::link.edit :route="route('admin.academy.episodes.edit' , $episode)" title="{{$episode->title}}"/>
                                    @endcan
                                    @can('course-delete')
                                        <x-main::link.delete :route="route('admin.academy.episodes.destroy' , $episode)" title="{{$episode->title}}"/>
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
                            <td colspan="6" class="p-3">
                                {{$episodes->appends($_GET)->links()}}
                            </td>
                        </tr>
                    </x-slot:foot>
                @endif
            </x-main::table>
        </x-main::box>
    @endsection

</x-main::admin-list-layout>

