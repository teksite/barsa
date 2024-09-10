<x-main::admin-editor-layout>
    @section('title' , __('create a new :title',['title'=>__('form')]))
    @section('formRoute',route('admin.forms.store'))
    @section('header-description' , __("in this window you create a new :title" , ["title"=>__('form')]))


    @section('hero-start-section')
        <x-main::link-header :title="__('all :title',['title' =>__('forms')])" :href="route('admin.forms.index')"/>

    @endsection
    @section('hero-end-section')

    @endsection

    @section('main')

        <section class="xl:w-2/3">
            <div class="mb-3">
                <div class="flex items-center gap-3">
                    <x-main::input-label for="title" value="{{__('title')}}" class="!mb-0"/>
                    <x-main::input-text id="title" class="block mt-1 w-full bg" type="text" name="title"
                                        :value="old('title')"/>
                </div>
                <x-main::input-error :messages="$errors->get('title')" class="mt-2"/>
            </div>

            <div class="mb-3">
                <div class="flex items-center gap-3">
                    <x-main::input-label for="emails" value="{{__('emails')}}" class="!mb-0"/>
                    <x-main::input-text id="emails" class="block mt-1 w-full bg" type="text" name="emails"
                                        :value="old('emails')"/>
                </div>
                <x-main::input-error :messages="$errors->get('phones')" class="mt-2"/>
            </div>
            <div class="mb-3">
                <div class="flex items-center gap-3">
                    <x-main::input-label for="phones" value="{{__('phones')}}" class="!mb-0"/>
                    <x-main::input-text id="phones" class="block mt-1 w-full bg" type="text" name="phones"
                                        :value="old('phones')"/>
                </div>
                <x-main::input-error :messages="$errors->get('phones')" class="mt-2"/>
            </div>

            <div class="mb-3">
                <div class="flex items-center gap-3">
                    <x-main::input-label for="URLs" value="{{__('URLs')}}" class="!mb-0"/>
                    <x-main::input-text id="URLs" class="block mt-1 w-full bg" type="text" name="urls"
                                        :value="old('urls')"/>
                </div>
                <x-main::input-error :messages="$errors->get('urls')" class="mt-2"/>
            </div>
            <div class="mb-3">
                <div class="flex items-center gap-3">
                    <x-main::input-label for="telegram_id" value="{{__('telegram_id')}}" class="!mb-0"/>
                    <x-main::input-text id="telegram_id" class="block mt-1 w-full bg" type="text" name="telegram_id"
                                        :value="old('telegram_id')"/>
                </div>
                <x-main::input-error :messages="$errors->get('telegram_id')" class="mt-2"/>
            </div>
        </section>
        <x-main::box class="mb-3">
            <x-main::input-label for="body" value="{{__('body')}}"/>
            <x-main::input-textarea id="body" class="block mt-1 w-full" rows="3" name="body">{{old('body')}}</x-main::input-textarea>
            <x-main::input-error :messages="$errors->get('body')" class="mt-2"/>
        </x-main::box>
    @endsection


</x-main::admin-editor-layout>
