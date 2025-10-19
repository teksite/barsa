<x-lareon::admin-entry-layout>
    @section('title', __(':title list',['title'=>__('groups')]))
    @section('formRoute', route('admin.academy.groups.store'))
    @section('description', __('groups are used to categorize and organize courses'))
    @can('admin.course.create')
        @section('form')
            <x-lareon::sections.text :title="__('title')" name="title" :placeholder="__('enter a unique :title' ,['title'=>__('title')])" :required="true"/>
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
                                <x-lareon::link.edit :href="route('admin.academy.groups.edit' , $group)" can="admin.course.edit"/>
                                <x-lareon::link.delete :href="route('admin.academy.groups.destroy' , $group)" can="admin.course.delete"/>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-lareon::table>
            {{$groups->appends($_GET)->links()}}

        </x-lareon::box>
    @endsection

</x-lareon::admin-entry-layout>
