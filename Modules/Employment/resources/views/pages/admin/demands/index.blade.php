<x-main::admin-list-layout>
        @section('title' , __(':title list',['title'=>__('demands')]))
        @section('header-description' , __("in this window you can see all :title", ['title'=>__('demands')]))

        @section('hero-start-section')
        <x-main::input.select name="opportunity" onchange="window.location = this.value">
            <option value="{{route('admin.occupations.demands.index')}}">{{__('all')}}</option>
            @foreach(\Modules\Employment\Models\Opportunity::query()->select('title','id')->get() as $opprtnty)
                <option  {{isset($opportunity) && $opportunity->id ==$opprtnty->id ? 'selected' : ''}} value="{{route('admin.occupations.demands.index', ['opportunity'=>$opprtnty])}}">{{$opprtnty->title}}</option>
            @endforeach
        </x-main::input.select>
{{--            @can('job-demand-delete')--}}
{{--                <x-main::link.trash :route="route('admin.occupations.demands.trash.index')" count="{{$trashCount}}"/>--}}
{{--            @endcan--}}
        @endsection
        @section('hero-end-section')
            <x-main::search/>
        @endsection

    @section('main')

        <x-main::box>
            <x-main::table :header="['id'=>'#','name'=>'name','phone'=>'phone' ,'job_title'=>'opportunity' ,'result'=>'result','created_at'=>'created at',]">
                @if($demands->count())
                    @foreach($demands as $key=>$demand)
                        <tr class="group hover:bg-slate-100">
                            <td class="p-3">{{$demands->firstItem() + $key}}</td>
                            <td class="p-3">{{$demand->name}}</td>
                            <td class="p-3">{{$demand->phone}}</td>
                            <td class="p-3">{{$demand->job_title}}</td>
                            <td class="p-3">{{__($demand->result)}}</td>
                            <td class="p-3">{{$demand->created_at}}</td>
                            <td class="p-3">
                                <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                        <x-main::link.show :route="$demand->file" title="{{$demand->title}}"/>
                                    @can('job-demand-edit')
                                        <x-main::link.edit :route="route('admin.occupations.demands.edit' , $demand)" title="{{$demand->title}}"/>
                                    @endcan
                                    @can('job-demand-delete')
                                        <x-main::link.delete :route="route('admin.occupations.demands.destroy' , $demand)" title="{{$demand->title}}"/>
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
                @if($demands?->links())
                    <x-slot:foot>
                        <tr>
                            <td colspan="4" class="p-3">
                                {{$demands->appends($_GET)->links()}}
                            </td>
                        </tr>
                    </x-slot:foot>
                @endif
            </x-main::table>
        </x-main::box>
    @endsection

</x-main::admin-list-layout>

