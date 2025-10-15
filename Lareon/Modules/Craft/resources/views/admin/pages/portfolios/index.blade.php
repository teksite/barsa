<x-lareon::admin-list-layout>
    @section('title', __(':title list',['title'=>__('portfolios')]))
    @section('description', __('portfolios is a collection of a person’s work samples or projects, often used to showcase their skills and achievements'))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.craft.groups.index')" :title="__('all :title' ,['title'=>__('groups')])" color="index" can="admin.portfolio.read"/>
        <x-lareon::link.btn-outline :href="route('admin.craft.groups.portfolios.create' ,$group)" :title="__('create a new one')" color="create" can="admin.portfolio.create"/>
{{--        <x-lareon::link.trash :count="$count" :href="route('admin.craft.groups.portfolios.trash.index')" :title="__('trash :title',['title'=>__('portfolios')])" color="create" can="admin.page.create"/>--}}
    @endsection
    @section('list')
        <x-lareon::box>
            <x-lareon::table :headers="['id'=>'#',__('image'),'title'=>__('title') ,]">
                @if(count($portfolios))
                    @foreach($portfolios as $key=>$portfolio)
                        <tr>
                            <td class="p-3">{{$portfolios->firstItem() + $key}}</td>
                            <td class="p-3"><img src="{{$portfolio->featured_image}}" alt="{{$portfolio->title}}" width="90" height="60" loading="lazy" decoding="async" fetchpriority="low"></td>
                            <td class="p-3">{{$portfolio->title}}</td>
                            <td>
                                <div class="action">
                                    <x-lareon::link.show :href="$portfolio->path()"/>
                                    <x-lareon::link.edit :href="route('admin.craft.groups.portfolios.edit' ,[$group, $portfolio])" can="admin.portfolio.edit"/>
                                    <x-lareon::link.delete :href="route('admin.craft.groups.portfolios.destroy' , [$group, $portfolio])" can="admin.portfolio.delete"/>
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
            {{$portfolios->appends($_GET)->links()}}
        </x-lareon::box>
    @endsection

</x-lareon::admin-list-layout>
