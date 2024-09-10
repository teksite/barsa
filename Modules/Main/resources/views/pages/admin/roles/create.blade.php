<x-main::admin-editor-layout>
    @section('title' , __('new :title',['title'=>__('role')]))))
    @section('formRoute',route('admin.roles.store'))
    @section('header-description' , __("in this window you create a new :title" , ["title"=>__('role')]))


@section('hero-start-section')
        <x-main::link-header :title="__('all :title',['title' =>__('roles')])" :href="route('admin.roles.index')"/>
    @endsection
    @section('hero-end-section')

    @endsection

    @section('main')
        <x-main::box class="grid gap-6 md:grid-cols-2">
            <div class="my-3">
                <x-main::input-label for="title" value="{{__('title')}}"/>
                <x-main::input-text id="title" class="block mt-1 w-full" type="text" name="title"
                                    :value="old('title')"/>
                <x-main::input-error :messages="$errors->get('title')" class="mt-2"/>
            </div>

            <div class="my-3">
                <x-main::input-label for="description" value="{{__('description')}}"/>
                <x-main::input-text id="description" class="block mt-1 w-full" type="text" name="description"
                                    :value="old('description')"/>
                <x-main::input-error :messages="$errors->get('description')" class="mt-2"/>
            </div>
        </x-main::box>
    @endsection


    @section('aside')
        <x-main::box>
            <x-main::input-select name="permissions[]" :multiple="true" class="block w-full">
                @foreach($permissions as $permission)
                    <option value="{{$permission->id}}">{{$permission->title}}</option>
                @endforeach

            </x-main::input-select>
            <x-main::input-error :messages="$errors->get('permissions')" class="mt-2"/>
            <x-main::input-error :messages="$errors->get('permissions.*')" class="mt-2"/>
        </x-main::box>

    @endsection

</x-main::admin-editor-layout>
