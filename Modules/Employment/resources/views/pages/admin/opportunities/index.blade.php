<x-main::admin-layout>
    @section('title' , __(':title list',['title'=>__('opportunities')]))
    @section('header-description' , __("in this window you can see all :title", ['title'=>__('opportunities')]))

    @section('hero-start')
        @can('job-opportunity-create')
            <x-main::link-header :title="__('new :title',['title'=>__('opportunity')])" :href="route('admin.occupations.opportunities.create')"/>
        @endcan
    @endsection
    @section('hero-end')
        <x-main::search/>
    @endsection

    <x-main::box>
        <x-main::table :header="['id'=>'#','title'=>__('title'),'status'=>__('status'),__('demands'),]">
            @if($opportunities->count())
                @foreach($opportunities as $opportunity)
                    <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                        <td class="p-3">{{$opportunities->firstItem() + $loop->index}}</td>
                        <td class="p-3">{{$opportunity->title}}</td>
                        <td class="p-3">{{$opportunity->status}}</td>
                        <td class="p-3">
                            <a href="{{route('admin.occupations.demands.index')}}">
                                {{$opportunity->demands->count()}}
                            </a></td>
                        <td class="p-3">
                            <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                @can('job-opportunity-edit')
                                <x-main::link-edit :route="route('admin.occupations.opportunities.edit' , $opportunity)" title="{{$opportunity->name}}"/>
                                @endcan

                                @can('job-opportunity-delete')
                                <x-main::link-delete :route="route('admin.occupations.opportunities.destroy' , $opportunity)" title="{{$opportunity->name}}"/>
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
            @if($opportunities?->links())
                <x-slot:foot>
                    <tr>
                        <td colspan="4" class="p-3">
                            {{$opportunities->appends($_GET)->links()}}
                        </td>
                    </tr>
                </x-slot:foot>
            @endif
        </x-main::table>
    </x-main::box>
</x-main::admin-layout>
