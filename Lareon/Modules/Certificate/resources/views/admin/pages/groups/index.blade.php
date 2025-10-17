<x-lareon::admin-entry-layout>
    @section('title', __(':title list',['title'=>__('groups')]))
    @section('formRoute', route('admin.certificates.groups.store'))
    @section('description', __('this section is used to categorize certifications'))
    @can('admin.certificate.create')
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
                                <x-lareon::link.edit :href="route('admin.certificates.groups.edit' , $group)" can="admin.certificate.edit"/>
                                <x-lareon::link.delete :href="route('admin.certificates.groups.destroy' , $group)" can="admin.certificate.delete"/>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-lareon::table>
            {{$groups->appends($_GET)->links()}}

        </x-lareon::box>
    @endsection

</x-lareon::admin-entry-layout>
