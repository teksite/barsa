<x-main::admin-editor-layout :instance="$mail" method="PATCH">
    @section('title' , __('edit :title',['title'=>__('email')]))))
    @section('header-description' , __("in this window you can edit the :title (:item)", ['title'=>__('mail') , 'item'=>__('newsletter')]))

    @section('formRoute',route('admin.newsletters.mails.update', $mail))

    @section('hero-start-section')

        <x-main::link-header :title="__('all :title',['title' =>__('mails')])" :href="route('admin.newsletters.mails.index')"/>

    @endsection
    @section('hero-end-section')
        @can('newsletter-delete')
            <x-main::link-delete :route="route('admin.newsletters.mails.destroy' , $mail)" title="{{$mail->name}}"/>
        @endcan
    @endsection

    @section('main')
        <x-main::box class="">
            <div class="my-3">
                <x-main::input-label for="email" value="{{__('email')}}"/>
                <x-main::input-text id="email" class="block mt-1 w-full" type="email" name="email"
                                    :value="old('email') ?? $mail->email"/>
                <x-main::input-error :messages="$errors->get('email')" class="mt-2"/>
            </div>
            <div class="my-3">
                <div class="flex items-center gap-3">
                    <x-main::input-checkbox id="stance" name="stance" value="on" :checked="$mail->stance =='on' "/>
                    <x-main::input-label for="stance" class="!mb-0" value="{{__('stance')}}"/>
                </div>
                <x-main::input-error :messages="$errors->get('stance')" class="mt-2"/>
            </div>
        </x-main::box>
    @endsection


    @section('aside')

    @endsection

</x-main::admin-editor-layout>
