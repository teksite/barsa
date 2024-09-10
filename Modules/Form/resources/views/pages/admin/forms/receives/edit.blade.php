<x-main::admin-editor-layout :instance="$receive" method="PATCH">
    @section('title' , __('show :title',['title'=>__('receive') ."- $form->title"]))

    @section('header-description' , __("in this window you can see details of one item from :title", ['title'=>$form->title]))

    @section('formRoute',route('admin.forms.receives.update', [$form ,$receive]))

    @section('hero-start-section')
        <x-main::link-header :title="__('all :title',['title' =>__('receives')])" :href="route('admin.forms.receives.index',$form)"/>
        <x-main::link-header :title="__('all :title',['title' =>__('forms')])" :href="route('admin.forms.index')"/>
    @endsection
    @section('hero-end-section')
        @can('form-receive-delete')
            <x-main::link-delete :route="route('admin.forms.receives.destroy',[$form , $receive])" title="{{$form->name}}"/>
        @endcan
    @endsection

    @section('main')
        <div class="gap-6 grid 2xl:grid-cols-3">
            <section class="2xl:col-span-2">
                <x-main::table class="bg">
                    @foreach($receive->data as $item=>$value)
                        <tr>
                            <th class="p-3 fotn-bold">{{$item}}</th>
                            <td class="p-3">
                                @if(is_string($value)) {{$value}} @elseif(is_array($value)) {{implode(', ',$value)}}  @endif
                            </td>
                        </tr>

                    @endforeach
                </x-main::table>
            </section>
            <section class="2xl:col-span-1">
                <x-main::table class="">
                    <tr>
                        <th class="text-start p-3">{{__('ip')}}</th>
                        <td class="p-3">{{$receive->ip_address}}</td>
                    </tr>
                    <tr>
                        <th class="text-start p-3">{{__('url')}}</th>
                        <td class="p-3">{{$receive->url}}</td>
                    </tr>
                    <tr>
                        <th class="text-start p-3">{{__('who read it')}}</th>
                        <td class="p-3">{{$receive->user_id ? $receive->user->name ."($receive->user_id)": ' - '}}</td>
                    </tr>
                    <tr>
                        <th class="text-start p-3">{{__('read at')}}</th>
                        <td class="p-3">{{dateAdapter($receive->read_at) ?? '-'}}</td>
                    </tr>
                </x-main::table>
            </section>
        </div>

    @endsection

    @section('aside')
        <x-main::box class="mb-3">
            <x-main::input-label for="body" value="{{__('note')}}"/>
            <x-main::input-textarea id="body" class="block mt-1 w-full" rows="3"
                                    name="note">{{old('note') ?? $receive->note}}</x-main::input-textarea>
            <x-main::input-error :messages="$errors->get('note')" class="mt-2"/>
        </x-main::box>
    @endsection

</x-main::admin-editor-layout>
