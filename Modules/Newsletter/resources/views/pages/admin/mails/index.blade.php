<x-main::admin-creator-layout>

    @section('title' , __(':title list',['title'=>__('mail')]))

    @section('header-description' , __("in this window you can see all :title and create new one", ['title'=>__('mails')]))

    @section('formRoute',route('admin.newsletters.mails.index'))

    @section('hero-end')
        <x-main::search/>
    @endsection

    @section('form')
        <h2 class="text-center">
            {{__('new :title',['title'=>__('mail')])}}
        </h2>
        <hr class="my-3">
        <div class="my-3">
            <x-main::input-label for="title" :value="__('email')"/>
            <x-main::input-text id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email') "/>
            <x-main::input-error :messages="$errors->get('email')" class="mt-2"/>
        </div>
        <div class="my-3">
           <div class="flex items-center gap-3">
               <x-main::input-checkbox id="stance" name="stance" value="on" :checked="true"/>
               <x-main::input-label for="stance" class="!mb-0" value="{{__('stance')}}"/>
           </div>
            <x-main::input-error :messages="$errors->get('stance')" class="mt-2"/>
        </div>
    @endsection


    @section('end-column')
        <x-main::box class="lg:col-span-2">
            <h2 class="text-center">
                {{__('list')}}
            </h2>
            <hr class="my-3">
            <x-main::table :header="['#',__('title'),__('stance'),]">
                @if($mails->count())
                    @foreach($mails as $mail)
                        <tr class="group hover:bg-slate-100 dark:hover:bg-slate-700">
                            <td class="p-3">{{$mails->firstItem() + $loop->index}}</td>
                            <td class="p-3">{{$mail->email}}</td>
                            <td class="p-3">{{$mail->stance}}</td>
                            <td class="p-3">
                                <div class="flex items-center justify-end invisible group-hover:visible gap-3">
                                    @can('newsletter-edit')
                                        <x-main::link-edit :route="route('admin.newsletters.mails.edit' , $mail)" title="{{$mail->name}}"/>
                                    @endcan

                                @can('newsletter-delete')
                                        <x-main::link-delete :route="route('admin.newsletters.mails.destroy' , $mail)" title="{{$mail->name}}"/>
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
                @if($mails?->links())
                    <x-slot:foot>
                        <tr>
                            <td colspan="4" class="p-3">
                                {{$mails->appends($_GET)->links()}}
                            </td>
                        </tr>
                    </x-slot:foot>
                @endif
            </x-main::table>
        </x-main::box>

    @endsection

</x-main::admin-creator-layout>
