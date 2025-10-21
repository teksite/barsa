<x-lareon::admin-trash-layout :trash="route('admin.system.solutions.trash.index')" :index="route('admin.system.solutions.index')" title="{{__('solutions')}}">
    @section('list')
        <x-lareon::box>
            <x-lareon::table :headers="['id'=>'#','title'=>__('title'),]">
                @if(count($solutions))
                @foreach($solutions as $key=>$solution)
                    <tr>
                        <td class="p-3">{{$solutions->firstItem() + $key}}</td>
                        <td>{{$solution->title}}</td>
                        <td>
                            <div class="action">
                                <x-lareon::link.restore :href="route('admin.system.solutions.trash.reinstate' , $solution->id)" can="admin.software.delete"/>
                                <x-lareon::link.delete :href="route('admin.system.solutions.trash.prune' , $solution->id)" can="admin.software.trash"/>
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
            {{$solutions->appends($_GET)->links()}}
        </x-lareon::box>
    @endsection

</x-lareon::admin-list-layout>
