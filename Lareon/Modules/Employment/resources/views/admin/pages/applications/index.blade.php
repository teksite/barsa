<x-lareon::admin-list-layout>
    @section('title', __(':title list',['title'=>__('applications')]))
    @section('description', __('the application section contains individuals who have submitted job requests and are pending review'))
    @section('header.start')
        <x-lareon::link.trash :count="$count" :href="route('admin.employments.applications.trash.index')" :title="__('trash :title',['title'=>__('applications')])" color="create" can="admin.application.create"/>
    @endsection
    @section('list')
        <x-lareon::box>
            <x-lareon::table :headers="['id'=>'#','name'=>__('name'),'email'=>__('email'),'phone'=>__('phone'),'vacancy_title'=>__('vacancy'),'result'=>__('result'),]">
                @if(count($applications))
                    @foreach($applications as $key=>$application)
                        <tr>
                            <td class="p-3">{{$applications->firstItem() + $key}}</td>
                            <td class="{{is_null($application->read_at) ? 'font-bold' :''}}">{{$application->name}}</td>
                            <td>{{$application->email}}</td>
                            <td>{{$application->phone}}</td>
                            <td>{{$application->vacancy_title}}</td>
                            <td>
                                <span class="{{ match($application->result->value) {1 => 'badge-yellow',2 => 'badge-red',default => 'badge-green',} }}">
                                    {{__($application->result->getName())}}
                                </span>
                            </td>
                            <td>
                                <div class="action">
                                    <x-lareon::link.show :href="$application->showFile()"/>
                                    <x-lareon::link.edit :href="route('admin.employments.applications.edit' , $application)" can="admin.vacancy.application.edit"/>
                                    <x-lareon::link.delete :href="route('admin.employments.applications.destroy' , $application)" can="admin.vacancy.application.delete"/>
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
            {{$applications->appends($_GET)->links()}}
        </x-lareon::box>
    @endsection

</x-lareon::admin-list-layout>
