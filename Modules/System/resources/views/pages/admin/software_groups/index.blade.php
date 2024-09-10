<x-main::admin-creator-layout>

    @section('title' , __(':title list',['title'=>__('groups')]))

    @section('header-description' , __("in this window you can see all :title and create new one", ['title'=>__('groups')]))

    @section('formRoute',route('admin.solutions.groups.index', $solution))

    @section('hero-start')
        <x-main::link-header :title="__(':title list',['title' =>__('solutions')])" :href="route('admin.solutions.index')"/>
    @endsection
    @section('hero-end')
        <x-main::search/>
    @endsection

    @section('form')
        <h2 class="text-center">
            {{__('new :title',['title'=>__('group')])}}
        </h2>
        <hr class="my-3">
        <div class="my-3">
            <x-main::input-label for="title" value="{{__('title')}}"/>
            <x-main::input-text id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title') "/>
            <x-main::input-error :messages="$errors->get('title')" class="mt-2"/>
        </div>
    @endsection


    @section('end-column')
        <x-main::box class="lg:col-span-2">
            <h2 class="text-center">
                {{__('list')}}
            </h2>
            <hr class="my-3">
            <x-main::table :header="['id'=>'#','title'=>'title',]">
                @if($groups->count())
                    @foreach($groups as $group)
                        <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                            <td class="p-3">{{$groups->firstItem() + $loop->index}}</td>
                            <td class="p-3">{{$group->title}}</td>
                            <td class="p-3">
                                <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                    @can('software-edit')
                                        <x-main::link-edit :route="route('admin.solutions.groups.edit' ,[$solution , $group])" title="{{$group->title}}"/>
                                        <x-main::link-delete :route="route('admin.solutions.groups.destroy' ,[$solution , $group])" title="{{$group->title}}"/>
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
                @if($groups?->links())
                    <x-slot:foot>
                        <tr>
                            <td colspan="4" class="p-3">
                                {{$groups->appends($_GET)->links()}}
                            </td>
                        </tr>
                    </x-slot:foot>
                @endif
            </x-main::table>
        </x-main::box>

    @endsection

</x-main::admin-creator-layout>


