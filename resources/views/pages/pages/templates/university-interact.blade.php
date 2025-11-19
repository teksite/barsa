<x-client-layout :seo="$seo">
@php
$ways=array_merge([
   'student'=> [ 'data'=> $extra['student'] ?? [], 'form'=>4 ] ,
   'course'=> [ 'data'=> $extra['course'] ?? [], 'form'=>null] ,
   'project'=> [ 'data'=> $extra['project'] ?? [], 'form'=>5 ] ,
   'finance'=> [ 'data'=> $extra['finance'] ?? [], 'form'=>6 ] ,

       ]);
    @endphp
    <x-slot name="editAddressPage">{{route('admin.pages.edit',$page)}}</x-slot>
    <main id="page-content" class="university-page">
        <x-banner.big :title="$page->title" :image="$page->banner" :breadcrumb="$page->breadcrumb()"/>

        <section class="inner-container mt-6 md:mt-24 mb-3 md:mb-24">
            <div class="mb-12">
                {!! $page->body !!}
            </div>
            @isset($extra['cooperation-ways'])
                <section>
                    @isset($extra['cooperation-ways']['title'])
                        <h2>
                            {{$extra['cooperation-ways']['title']}}
                        </h2>
                    @endisset
                    {!! $extra['cooperation-ways']['content'] ?? '' !!}
                    @if(isset($extra['cooperation-ways']['items']))
                        <ul class="list-disc list-inside paragraph mb-3 space-y-3">
                            @foreach($extra['cooperation-ways']['items'] as $item)
                                <li>
                                    <p>
                                        {{$item}}
                                    </p>
                                </li>
                            @endforeach
                        </ul>

                    @endif
                </section>
            @endisset
            @foreach($ways as $key=>$way)
                @isset($way['data'])
                    <section class="grid lg:grid-cols-2 gap-6 py-24" id="student">
                        <div class="">
                            @isset($way['data']['title'])
                                <h3>
                                    {{$way['data']['title']}}
                                </h3>
                            @endisset
                            {!! $way['data']['content'] ?? ''!!}
                            @if($way['form'])
                                    <x-button.outline size="md" x-data="" x-on:click.prevent="$dispatch('open-modal', 'open-{{$loop->iteration}}-modal')" aria-controls="open-{{$loop->iteration}}-modal"  type="button" title="{{__('send request')}} {{$way['data']['title'] ?? ''}}">
                                        {{__('send request')}}
                                    </x-button.outline>

                                    <x-modal name="open-{{$loop->iteration}}-modal" focusable>
                                        <div class="" id="ModalCV">
                                            <div class="flex justify-between item" id="">
                                                <div class="flex gap-3 items-center justify-start">
                                                    <img src="{{'/uploads/logo/logo.png'}}" alt="{{__('employment in :title',['title'=>__(config('app.name'))])}}" loading="lazy" fetchPriority="low" decoding="async" height="75" width="75">
                                                    <h3 id="modalTitle" class="!mb-0">
                                                        {{$way['data']['title'] ?? __('send your request')}}
                                                    </h3>
                                                </div>
                                            </div>
                                            <hr class="my-3 border-zinc-300">
                                            <div class="modal-description" >
                                                <x-questionnaire::form-layout form="{{$loop->iteration === 0 ? '5' : ($loop->iteration == 1  ? '5' : '6') }}" :page="$page->title"/>
                                            </div>
                                        </div>
                                    </x-modal>

                            @endif

                        </div>
                        <div class="">
                            <img src="{{$way['data']['image']}}" class="mx-auto sticky top-6" alt="{{$way['data']['title']}}" width="600" height="400" loading="lazy" fetchPriority="low" decoding="async">
                        </div>
                    </section>
        @endisset

            @endforeach

    </main>
</x-client-layout>
