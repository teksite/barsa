<x-lareon::admin-entry-layout>
    @section('title', __(':title list',['title'=>__('groups')]))
    @section('formRoute', route('admin.craft.groups.store'))
    @section('description', __('groups are used to categorize portfolios'))
    @can('admin.portfolio.create')
        @section('form')
            <x-lareon::sections.text :title="__('title')" name="title" :placeholder="__('enter a unique :title' ,['title'=>__('title')])" :required="true" :value="old('title')"/>
            <x-lareon::sections.text :title="__('slug')" name="slug" :placeholder="__('enter a unique :title' ,['title'=>__('slug')])" :required="true" :value="old('slug' , 'gr-port-'.time())"/>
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
                                <x-lareon::link.sub :href="route('admin.craft.groups.portfolios.index' , $group)" can="admin.portfolio.read"/>
                                <x-lareon::link.edit :href="route('admin.craft.groups.edit' , $group)" can="admin.portfolio.edit"/>
                                <x-lareon::link.delete :href="route('admin.craft.groups.destroy' , $group)" can="admin.portfolio.delete"/>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-lareon::table>
            {{$groups->appends($_GET)->links()}}

        </x-lareon::box>
    @endsection

</x-lareon::admin-entry-layout>
