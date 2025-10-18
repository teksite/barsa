<x-lareon::admin-trash-layout :trash="route('admin.employments.vacancies.trash.index')" :index="route('admin.employments.vacancies.index')" title="{{__('vacancies')}}">
    @section('list')
        <x-lareon::box>
            <x-lareon::table :headers="['id'=>'#','name'=>__('name'),]">
                @if(count($vacancies))
                @foreach($vacancies as $key=>$vacancy)
                    <tr>
                        <td class="p-3">{{$vacancies->firstItem() + $key}}</td>
                        <td>{{$vacancy->name}}</td>
                        <td>
                            <div class="action">
                                <x-lareon::link.restore :href="route('admin.employments.vacancies.trash.reinstate' , $vacancy->id)" can="admin.vacancy.application.delete"/>
                                <x-lareon::link.delete :href="route('admin.employments.vacancies.trash.prune' , $vacancy->id)" can="admin.vacancy.application.trash"/>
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
            {{$vacancies->appends($_GET)->links()}}
        </x-lareon::box>
    @endsection

</x-lareon::admin-list-layout>
