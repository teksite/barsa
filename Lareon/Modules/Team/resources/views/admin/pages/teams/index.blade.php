<x-lareon::admin-list-layout>
    @section('title', __(':title list',['title'=>__('teams')]))
    @section('description', __('teams are content entry on a website, used for articles, news, or updates. they typically include text, images, and other media and can be categorized and timestamped'))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.teams.create')" :title="__('create a new one')" color="create" can="admin.team.create"/>
    @endsection
    @section('list')
        <x-lareon::box>
            <x-lareon::table :headers="['id'=>'#',__('image'),'name'=>__('name'),'label'=>__('label'),'phone'=>__('phone'),]">
                @if(count($teams))
                @foreach($teams as $key=>$team)
                    <tr>
                        <td class="p-3">{{$teams->firstItem() + $key}}</td>
                        <td class="p-3"><img src="{{$team->featured_image}}" alt="{{$team->title}}" width="90" height="60" loading="lazy" decoding="async" fetchpriority="low"></td>
                        <td>{{$team->name}}</td>
                        <td>{{$team->label}}</td>
                        <td>{{$team->phone }}</td>
                        <td>
                            <div class="action">
                                <x-lareon::link.edit :href="route('admin.teams.edit' , $team)" can="admin.team.edit"/>
                                <x-lareon::link.delete :href="route('admin.teams.destroy' , $team)" can="admin.team.delete"/>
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
            {{$teams->appends($_GET)->links()}}
        </x-lareon::box>
    @endsection

</x-lareon::admin-list-layout>
