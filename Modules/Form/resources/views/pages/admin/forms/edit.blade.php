<x-main::admin-editor-layout :instance="$form" method="PATCH">
    @section('title' , __('edit :title',['title'=>__('form')]))
    @section('header-description' , __("in this window you can edit the :title (:item)", ['title'=>__('form') , 'item'=>$form->id]))

    @section('formRoute',route('admin.forms.update', $form))

    @section('hero-start-section')
        <x-main::link-header :title="__('all :title',['title' =>__('forms')])" :href="route('admin.forms.index')"/>
    @can('form-create')
            <x-main::link-header :title="__('new :title',['title'=>__('form')])" :href="route('admin.forms.create')"/>
        @endcan
        @can('form-receive-read')
            <x-main::link-header :title="__('receives')" :href="route('admin.forms.receives.index',$form)"/>
        @endcan
    @endsection
    @section('hero-end-section')
        @can('form-delete')
            <x-main::link-delete :route="route('admin.forms.destroy' , $form)" title="{{$form->name}}"/>
        @endcan
    @endsection

    @section('main')

        <section class="xl:w-2/3">
            <div class="mb-3">
                <div class="flex items-center gap-3">
                    <x-main::input-label for="title" value="{{__('title')}}" class="!mb-0"/>
                    <x-main::input-text id="title" class="block mt-1 w-full bg" type="text" name="title"
                                        :value="old('title') ?? $form->title"/>
                </div>
                <x-main::input-error :messages="$errors->get('title')" class="mt-2"/>
            </div>
            <div class="mb-3">
                <div class="flex items-center gap-3">
                    <x-main::input-label for="emails" value="{{__('emails')}}" class="!mb-0"/>
                    <x-main::input-text id="emails" class="block mt-1 w-full bg" type="text" name="emails"
                                        :value="old('emails') ?? $form->emails->implode(',')"/>
                </div>
                <x-main::input-error :messages="$errors->get('emails')" class="mt-2"/>
            </div>

            <div class="mb-3">
                <div class="flex items-center gap-3">
                    <x-main::input-label for="phones" value="{{__('phones')}}" class="!mb-0"/>
                    <x-main::input-text id="phones" class="block mt-1 w-full bg" type="text" name="phones"
                                        :value="old('phones') ?? $form->phones->implode(',') ?? ''"/>
                </div>
                <x-main::input-error :messages="$errors->get('phones')" class="mt-2"/>
            </div>

            <div class="mb-3">
                <div class="flex items-center gap-3">
                    <x-main::input-label for="URLs" value="{{__('URLs')}}" class="!mb-0"/>
                    <x-main::input-text id="URLs" class="block mt-1 w-full bg" type="text" name="urls"
                                        :value="old('urls') ?? $form->urls->implode(',') ?? ''"/>
                </div>
                <x-main::input-error :messages="$errors->get('urls')" class="mt-2"/>
            </div>
            <div class="mb-3">
                <div class="flex items-center gap-3">
                    <x-main::input-label for="telegram_id" value="{{__('telegram_id')}}" class="!mb-0"/>
                    <x-main::input-text id="telegram_id" class="block mt-1 w-full bg" type="text" name="telegram_id"
                                        :value="old('telegram_id') ?? $form->telegram_id"/>
                </div>
                <x-main::input-error :messages="$errors->get('telegram_id')" class="mt-2"/>
            </div>
        </section>
        <x-main::box class="mb-3">
            <x-main::input-label for="body" value="{{__('body')}}"/>
            <x-main::input-textarea id="body" class="block mt-1 w-full" rows="3" name="body">{{old('body') ?? $form->body}}</x-main::input-textarea>
            <x-main::input-error :messages="$errors->get('body')" class="mt-2"/>
        </x-main::box>
    @endsection


</x-main::admin-editor-layout>
