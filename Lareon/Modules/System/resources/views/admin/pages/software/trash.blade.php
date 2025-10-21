<x-lareon::admin-trash-layout :trash="route('admin.system.software.trash.index')" :index="route('admin.system.software.index')" title="{{__('software')}}">
    @section('list')
        <x-lareon::box>
            <x-lareon::table :headers="['id'=>'#','title'=>__('title'),]">
                @if(count($software))
                @foreach($software as $key=>$soft)
                    <tr>
                        <td class="p-3">{{$software->firstItem() + $key}}</td>
                        <td>{{$soft->title}}</td>
                        <td>
                            <div class="action">
                                <x-lareon::link.restore :href="route('admin.system.software.trash.reinstate' , $soft->id)" can="admin.software.delete"/>
                                <x-lareon::link.delete :href="route('admin.system.software.trash.prune' , $soft->id)" can="admin.software.trash"/>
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
            {{$software->appends($_GET)->links()}}
        </x-lareon::box>
    @endsection

</x-lareon::admin-list-layout>
