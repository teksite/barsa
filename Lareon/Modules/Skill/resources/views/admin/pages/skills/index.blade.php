<x-lareon::admin-entry-layout>
    @section('title', __(':title list',['title'=>__('skills')]))
    @section('formRoute', route('admin.skills.store'))
    @section('description', __("skills are used to identify a user's capabilities"))
    @can('admin.skill.create')
        @section('form')
            <x-lareon::sections.text :title="__('title')" name="title" :placeholder="__('enter a unique :title' ,['title'=>__('title')])" :required="true"/>
        @endsection
    @endcan
    @section('list')
        <x-lareon::box>
            <x-lareon::table :headers="['id'=>'#','title'=>__('title') ,]">
                @foreach($skills as $key=>$skill)
                    <tr>
                        <td class="p-3">{{$skills->firstItem() + $key}}</td>
                        <td>{{$skill->title}}</td>
                        <td>
                            <div class="action">
                                <x-lareon::link.edit :href="route('admin.skills.edit' , $skill)" can="admin.skill.edit"/>
                                <x-lareon::link.delete :href="route('admin.skills.destroy' , $skill)" can="admin.skill.delete"/>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-lareon::table>
            {{$skills->appends($_GET)->links()}}

        </x-lareon::box>
    @endsection

</x-lareon::admin-entry-layout>
