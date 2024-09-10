<x-main::admin-editor-layout>
    @section('title' , __('new :title',['title'=>__('announcement')]))))
    @section('formRoute',route('admin.announcements.store'))
    @section('header-description' , __("in this window you create a new :title" , ["title"=>__('announcement')]))


    @section('hero-start-section')
        <x-main::link-header :title="__('all :title',['title'=>__('announcements')])" :href="route('admin.announcements.index')"/>
    @endsection
    @section('hero-end-section')

    @endsection

    @section('main')
        <x-main::box class="">
            <div class="my-3">
                <x-main::input-label for="title" value="{{__('title')}}"/>
                <x-main::input-text id="title" class="block mt-1 w-full md:w-1/2" type="text" name="title"
                                    :value="old('title')"/>
                <x-main::input-error :messages="$errors->get('title')" class="mt-2"/>
            </div>

            <div class="my-3">
                <x-main::input-label for="message" value="{{__('message')}}"/>
                <x-main::input-textarea id="message" rows="6" class="block mt-1 w-full" type="text"
                                        name="message">{{old('message')}}</x-main::input-textarea>
                <x-main::input-error :messages="$errors->get('message')" class="mt-2"/>
            </div>

            <div class="my-3">
                <div class="flex items-center gap-3">
                    <x-main::input-checkbox id="pinned" name="pinned" value="on"/>
                    <x-main::input-label class="!mb-0" for="pinned" :value="__('pinned')"/>
                </div>

                <x-main::input-error :messages="$errors->get('pinned')" class="mt-2"/>

            </div>
        </x-main::box>
    @endsection


    @section('aside')

        <x-main::box class="">
            <div class="flex items-center gap-3">
                <x-main::input-label class="!mb-0" for="pinned" :value="__('ways')"/>
                <x-main::input-select :multiple="true" name="routes[]" id="routes" class="block w-full">
                    <option value="site" selected >{{__('site')}}</option>
                    <option value="email" selected>{{__('email')}}</option>
                    <option value="sms">{{__('sms')}}</option>
                    <option value="telegram">{{__('telegram')}}</option>
                </x-main::input-select>
            </div>

            <x-main::input-error :messages="$errors->get('routes')" class="mt-2"/>
            <x-main::input-error :messages="$errors->get('routes.*')" class="mt-2"/>
        </x-main::box>

        @include('main::layouts.admin.sections.getuser')

        @include('main::layouts.admin.sections.roles' ,['none'=>true])

    @endsection

</x-main::admin-editor-layout>
