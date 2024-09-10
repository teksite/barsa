<x-main::admin-layout>
    @section('title' , __(':title list',['title'=>__('certificates')]))
    @section('header-description' , __("in this window you can see all :title", ['title'=>__('certificates')]))

    @section('hero-start')
        @can('certificate-create')
            <x-main::link-header :title="__('new :title',['title'=>__('certificates')])" :href="route('admin.certificates.create')"/>
        @endcan
        @can('certificate-delete')
            <x-main::link-trash :route="route('admin.certificates.trash.index')" count="{{$trashCount}}"/>
        @endcan

    @endsection

    @section('hero-end')
        <x-main::search/>
    @endsection

    <x-main::box>
        <x-main::table :header="['id'=>'#',__('featured image'),'title'=>__('title'),__('group'),]">
            @if($certificates->count())
                @foreach($certificates as $certificate)
                    <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                        <td class="p-3">{{$certificates->firstItem() + $loop->index}}</td>
                        <td class="p-3">
                            <img width="50" src="{{$certificate->featured_image}}" alt="{{__('featured image')}} {{$certificate->title}}" loading="lazy" decoding="async" fetchPriority="low">
                        </td>
                        <td class="p-3">{{$certificate->title}}</td>
                        <td class="p-3">{{$certificate->group->title}}</td>
                        <td class="p-3">
                            <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                            @can('certificate-edit')
                                    <x-main::link-edit :route="route('admin.certificates.edit' , $certificate)" title="{{$certificate->name}}"/>
                                @endcan

                                @can('certificate-delete')
                                <x-main::link-delete :route="route('admin.certificates.destroy' , $certificate)" title="{{$certificate->name}}"/>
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
</x-main::admin-layout>
