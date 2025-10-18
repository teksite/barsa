<x-lareon::admin-list-layout>
    @section('title', __(':title list',['title'=>__('vacancies')]))
    @section('description', __('the vacancy section displays available job positions and enables professionals to join the team'))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.employments.vacancies.create')" :title="__('create a new one')" color="create" can="admin.vacancy.create"/>
{{--        <x-lareon::link.trash :count="$count" :href="route('admin.employments.vacancies.trash.index')" :title="__('trash :title',['title'=>__('vacancies')])" color="create" can="admin.vacancy.create"/>--}}
    @endsection
    @section('list')
        <x-lareon::box>
            <x-lareon::table :headers="['id'=>'#',__('image'),'title'=>__('title'),'status'=>__('status'),]">
                @if(count($vacancies))
                    @foreach($vacancies as $key=>$vacancy)
                        <tr>
                            <td class="p-3">{{$vacancies->firstItem() + $key}}</td>
                            <td class="p-3"><img src="{{$vacancy->featured_image}}" alt="{{$vacancy->title}}" width="90" height="60" loading="lazy" decoding="async" fetchpriority="low"></td>
                            <td>{{$vacancy->title}}{!! $vacancy->label ? '<span class="text-xs text-teal-600">('.$vacancy->label.')</span>' : ''!!}</td>
                            <td>
                                <span class="{{ match($vacancy->status->value) {1 => 'badge-green',2 => 'badge-yellow',default => 'badge-red',} }}">
                                    {{__($vacancy->status->getName())}}
                                </span>
                            </td>
                            <td>
                                <div class="action">
                                    <x-lareon::link.show :href="$vacancy->path()"/>
                                    <x-lareon::link.edit :href="route('admin.employments.vacancies.edit' , $vacancy)" can="admin.vacancy.edit"/>
                                    <x-lareon::link.delete :href="route('admin.employments.vacancies.destroy' , $vacancy)" can="admin.vacancy.delete"/>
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
