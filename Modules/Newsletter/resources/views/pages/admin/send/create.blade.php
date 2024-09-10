<x-main::admin-editor-layout>
    @section('title' , __('new :title',['title'=>__('permission')]))))
    @section('formRoute',route('admin.newsletters.send.store'))
    @section('header-description' , __("in this window you create a new :title" , ["title"=>__('permission')]))


    @section('hero-start-section')
        <x-main::link-header :title="__('all')" :href="route('admin.newsletters.send.index')"/>

    @endsection
    @section('hero-end-section')

    @endsection

    @section('main')
        <x-main::box class="">
            <div class="my-3">
                <x-main::input-label for="title" value="{{__('title')}}"/>
                <x-main::input-text id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title')" />
                <x-main::input-error :messages="$errors->get('title')" class="mt-2"/>
            </div>

            <div class="my-3">
                <x-main::input-label for="content" value="{{__('content')}}"/>
                <x-main::input-textarea id="content" class="block mt-1 w-full" type="text" name="content">{!! old('description') !!}</x-main::input-textarea>
                <x-main::input-error :messages="$errors->get('content')" class="mt-2"/>
            </div>
        </x-main::box>
    @endsection


    @section('aside')

    @endsection

</x-main::admin-editor-layout>
