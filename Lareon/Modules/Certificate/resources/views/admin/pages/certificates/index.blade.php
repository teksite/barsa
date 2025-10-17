<x-lareon::admin-list-layout>
    @section('title', __(':title list',['title'=>__('certificates')]))
    @section('description', __("certificates demonstrate the platform's credibility and help the user assess its quality and compliance with standards"))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.certificates.create')" :title="__('create a new one')" color="create" can="admin.certificate.create"/>
        <x-lareon::link.trash :count="$count" :href="route('admin.certificates.trash.index')" :title="__('trash :title',['title'=>__('certificates')])" color="create" can="admin.certificate.create"/>
    @endsection
    @section('list')
        <x-lareon::box>
            <x-lareon::table :headers="['id'=>'#',__('image'),'title'=>__('title'),__('group'),]">
                @if(count($certificates))
                @foreach($certificates as $key=>$certificate)
                    <tr>
                        <td class="p-3">{{$certificates->firstItem() + $key}}</td>
                        <td class="p-3"><img src="{{$certificate->featured_image}}" alt="{{$certificate->title}}" width="90" height="60" loading="lazy" decoding="async" fetchpriority="low"></td>
                        <td>{{$certificate->title}}</td>
                        <td>{{$certificate->group?->title ?? '-'}}</td>
                        <td>
                            <div class="action">
                                <x-lareon::link.edit :href="route('admin.certificates.edit' , $certificate)" can="admin.certificate.edit"/>
                                <x-lareon::link.delete :href="route('admin.certificates.destroy' , $certificate)" can="admin.certificate.delete"/>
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
            {{$certificates->appends($_GET)->links()}}
        </x-lareon::box>
    @endsection

</x-lareon::admin-list-layout>
