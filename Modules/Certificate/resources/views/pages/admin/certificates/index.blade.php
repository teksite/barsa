<x-main::admin-list-layout>
        @section('title' , __(':title list',['title'=>__('certificates')]))
        @section('header-description' , __("in this window you can see all :title", ['title'=>__('certificates')]))

        @section('hero-start-section')
            @can('certificate-create')
                <x-main::link.header :title="__('new :title',['title' =>__('certificate')])" :href="route('admin.certificates.create')"/>
            @endcan
                @can('certificate-delete')
                    <x-main::link.trash :route="route('admin.certificates.trash.index')" count="{{$trashCount}}"/>
                @endcan
        @endsection
        @section('hero-end-section')
            <x-main::search/>
        @endsection

    @section('main')

        <x-main::box>
            <x-main::table :header="['id'=>'#','image' ,'title'=>'title' ,'created_at'=>'created at',]">
                @if($certificates->count())
                    @foreach($certificates as $key=>$certificate)
                        <tr class="group hover:bg-slate-100">
                            <td class="p-3">{{$certificates->firstItem() + $key}}</td>
                            <td class="p-3"><img src="{{$certificate->featured_image}}" alt="{{$certificate->title}}" width="150" height="50"></td>
                            <td class="p-3">{{$certificate->title}}</td>
                            <td class="p-3">{{$certificate->created_at}}</td>
                            <td class="p-3">
                                <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                    @can('certificate-edit')
                                        <x-main::link.edit :route="route('admin.certificates.edit' , $certificate)" title="{{$certificate->title}}"/>
                                    @endcan
                                        <x-main::link.show :route="route('admin.certificates.show' , $certificate)" title="{{$certificate->title}}"/>

                                    @can('certificate-delete')
                                        <x-main::link.delete :route="route('admin.certificates.destroy' , $certificate)" title="{{$certificate->title}}"/>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="6" class="p-3">
                            <p class="text-center">
                                {{__('no item has been found')}}
                            </p>
                        </td>
                    </tr>
                @endif
                @if($certificates?->links())
                    <x-slot:foot>
                        <tr>
                            <td colspan="4" class="p-3">
                                {{$certificates->appends($_GET)->links()}}
                            </td>
                        </tr>
                    </x-slot:foot>
                @endif
            </x-main::table>
        </x-main::box>
    @endsection

</x-main::admin-list-layout>

