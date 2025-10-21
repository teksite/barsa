<x-lareon::admin-entry-layout>
    @section('title', __(':title list',['title'=>__('groups')]) ." ($solution->title)")
    @section('formRoute', route('admin.system.solutions.groups.store',$solution))
    @section('description', __('each group organizes related software into a defined category, helping the user identify the appropriate solution more efficiently'))
    @can('admin.group.create')
        @section('form')
            <x-lareon::sections.text :title="__('title')" name="title" :placeholder="__('write a unique :title' ,['title'=>__('title')])" :required="true"/>
        @endsection
    @endcan
    @section('list')
        <x-lareon::box>
            <x-lareon::table :headers="['id'=>'#','title'=>__('title') ,]">
                @foreach($groups as $key=>$group)
                    <tr>
                        <td class="p-3">{{$groups->firstItem() + $key}}</td>
                        <td>{{$group->title}}</td>
                        <td>
                            <div class="action">
                                <x-lareon::link.edit :href="route('admin.system.solutions.groups.edit' , [$solution , $group])" can="admin.software.edit"/>
                                <x-lareon::link.delete :href="route('admin.system.solutions.groups.destroy' , [$solution , $group])" can="admin.software.delete"/>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-lareon::table>
            {{$groups->appends($_GET)->links()}}

        </x-lareon::box>
    @endsection

</x-lareon::admin-entry-layout>
