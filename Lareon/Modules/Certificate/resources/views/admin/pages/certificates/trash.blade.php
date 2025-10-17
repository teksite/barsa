<x-lareon::admin-trash-layout :trash="route('admin.certificates.trash.index')" :index="route('admin.certificates.index')" title="{{__('certificates')}}">
    @section('list')
        <x-lareon::box>
            <x-lareon::table :headers="['id'=>'#','title'=>__('title'),]">
                @if(count($certificates))
                @foreach($certificates as $key=>$certificate)
                    <tr>
                        <td class="p-3">{{$certificates->firstItem() + $key}}</td>
                        <td>{{$certificate->title}}</td>
                        <td>
                            <div class="action">
                                <x-lareon::link.restore :href="route('admin.certificates.trash.reinstate' , $certificate->id)" can="admin.certificate.trash"/>
                                <x-lareon::link.delete :href="route('admin.certificates.trash.prune' , $certificate->id)" can="admin.certificate.trash"/>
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
            {{$certificates->appends($_GET)->links()}}
        </x-lareon::box>
    @endsection

</x-lareon::admin-list-layout>
