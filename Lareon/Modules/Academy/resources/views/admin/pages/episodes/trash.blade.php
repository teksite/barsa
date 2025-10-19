<x-lareon::admin-trash-layout :trash="route('admin.academy.episodes.trash.index')" :index="route('admin.academy.episodes.index')" title="{{__('courses')}}">
    @section('list')
        <x-lareon::box>
            <x-lareon::table :headers="['id'=>'#','title'=>__('title'),]">
                @if(count($episodes))
                @foreach($episodes as $key=>$episode)
                    <tr>
                        <td class="p-3">{{$episodes->firstItem() + $key}}</td>
                        <td>{{$episode->title}}</td>
                        <td>
                            <div class="action">
                                <x-lareon::link.restore :href="route('admin.academy.episodes.trash.reinstate' , $episode->id)" can="admin.course.delete"/>
                                <x-lareon::link.delete :href="route('admin.academy.episodes.trash.prune' , $episode->id)" can="admin.course.trash"/>
                            </div>
                        </td>
                    </tr>
                @endforeach
                @else
                    <tr>
                        <td colspan="6">
                            <p class="text-center">
                                {{__('no item has been found')}}.
                            </p>
                        </td>
                    </tr>
                @endif
            </x-lareon::table>
            {{$episodes->appends($_GET)->links()}}
        </x-lareon::box>
    @endsection

</x-lareon::admin-list-layout>
