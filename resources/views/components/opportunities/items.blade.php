@php($random=rand(10000,9999))
<div>
    <div class="hidden lg:block  w-full">
        <div class="container flex justify-center w-full" x-data="{tab: 0}">
            <div class="flex flex-col justify-start w-full" id="opportunities-list" role="tablist">
                @foreach($instance as $opportunity)
                    <button type="button" role="tab" aria-selected="true"
                            aria-controls="aria-tab-{{$random}}-{{$loop->index}}" id="tab-{{$loop->index}}"
                            x-bind:aria-selected="tab =={{$loop->index}} ?? false"
                            class="job-opportunity-item px-3 py-6 text-lg overflow-hidden rounded-s-lg flex items-center gap-3 border border-slate-200 transform"
                            :class="{'z-20  font-bold bg-primary-900  text-white': tab === {{$loop->index}}, 'text-gray-700 dark:text-slate-300 ': tab !== {{$loop->index}}}"
                            @click.prevent="tab ={{$loop->index}}">
                    <span class=" p-1 aspect-square bg-gray-100 rounded-full flex items-center justify-center">
                        <span class="w-6 p-1 aspect-square bg-gray-50 rounded-full flex items-center justify-center text-xs p">
                            {{$loop->index + 1}}
                        </span>
                    </span>
                        <span class="opportunity-title">
                        {{$opportunity->title}}
                    </span>
                    </button>
                @endforeach

            </div>
            <div class="w-full border border-slate-200 rounded-e-lg" id="opportunities-box">
                @foreach($instance as $opportunity)
                    <div class="space-y-6" x-show="tab === {{$loop->index}}" id="aria-tab-{{$random}}-{{$loop->index}}">
                        <div x-show="tab === {{$loop->index}}" role="definition" aria-expanded="false"
                             :aria-expanded="tab === {{$loop->index}}"
                             x-transition:enter="transition duration-500 transform ease-in"
                             x-transition:enter-start="opacity-0">
                            <div class="p-3 md:p-6 ">
                                <div class="flex flex-col justify-between h-full">
                                    <div class="h-full overflow-y-auto opportunities-description">
                                        <div class="flex gap-3 items-center justify-start">
                                            <i class="tkicon briefcase fill-none stroke-orange-600" size="32"></i>
                                            <h3 class="!mb-0">
                                                {{$opportunity->title}}
                                            </h3>
                                        </div>
                                        @if($opportunity->body)
                                            <hr class="my-3">
                                            <p>
                                                {!! $opportunity->body !!}
                                            </p>
                                        @endif

                                        @if($opportunity->requirements->count())
                                            <hr class="my-3">
                                            <h4 class="!mb-2">
                                                {{__('these skills are required')}}
                                            </h4>
                                            <ul class="list-disc list-inside">
                                                @foreach($opportunity->requirements as $requirement)
                                                    <li class="p">
                                                        {{$requirement}}
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif

                                        @if($opportunity->advantages->count())
                                            <hr class="my-6">
                                            <h4 class="!mb-2">
                                                {{__('these skills are consider as advantages')}}
                                            </h4>
                                            <ul class="list-disc list-inside">
                                                @foreach($opportunity->advantages as $advantage)
                                                    <li class="p">
                                                        {{$advantage}}
                                                    </li>
                                                @endforeach
                                            </ul>

                                        @endif
                                    </div>
                                    <div class="min-h-fit h-fit max-h-fit opportunities-send  border-t border-slate-200 pt-6">
                                        <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'open-send-cv')"
                                                data-target="{{$opportunity->title}}"
                                                data-target-id="{{$opportunity->id}}"
                                                aria-controls="open-send-cv"
                                                class="send-cv-btn text-primary-900  hover:bg-primary-900 hover:text-white dark:text-slate-200 dark:hover:bg-slate-700 px-3 py-1 rounded-lg border border-primary-900 dark:border-slate-200"
                                                type="button"
                                                title="{{__('see details of :title',['title'=>$opportunity->title])}}">
                                            {{__('send your resume')}}
                                        </button>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="w-full lg:hidden">
        <div class="" x-data="{selected:null}">
            <div class="accordion-list" role="tablist">
                @foreach($instance as $opportunity)
                    <div class="p-3 rounded">
                        <button type="button" role="tab" title="{{__('open').'items.blade.php/'.__('close')}}"
                                class="w-full text-start flex items-center justify-between gap-6 border-b-2"
                                :class="selected === {{$loop->index}} ?  'text-orange-700  border-orange-700' :'text-gray-700 dark:text-slate-300  border-gray-400'"
                                @click="selected !== {{$loop->index}} ? selected = {{$loop->index}} : selected = null"
                                x-bind:aria-expanded="selected =={{$loop->index}} ?? false"
                                aria-controls="aria-accordion-{{$random}}-{{$loop->index}}">
                            {{$opportunity->title}}
                            <span x-text="selected !=  {{$loop->index}}? '+' : '-'">+</span>
                        </button>
                        <div class="overflow-hidden transition-all max-h-0 duration-700"
                             id="aria-accordion-{{$random}}-{{$loop->index}}" x-ref="container{{$loop->index}}"
                             x-bind:style="selected == {{$loop->index}} ? 'max-height: ' + $refs.container{{$loop->index}}.scrollHeight + 'px' : ''">
                            <div class="p-3 p">
                                @if($opportunity->body)
                                    <p>
                                        {!! $opportunity->body !!}
                                    </p>
                                @endif
                                @if($opportunity->requirements->count())
                                    <hr class="my-3">
                                    <h4 class="!mb-2">
                                        {{__('requirements')}}
                                    </h4>
                                    <ul class="list-disc list-inside">
                                        @foreach($opportunity->requirements as $requirement)
                                            <li class="p">
                                                {{$requirement}}
                                            </li>
                                        @endforeach
                                    </ul>

                                @endif
                                @if($opportunity->advantages->count())
                                    <hr class="my-6">
                                    <h4 class="!mb-2">
                                        {{__('advantages')}}
                                    </h4>
                                    <ul class="list-disc list-inside">
                                        @foreach($opportunity->advantages as $advantage)
                                            <li class="p">
                                                {{$advantage}}
                                            </li>
                                        @endforeach
                                    </ul>

                                @endif
                                <div
                                        class="min-h-fit h-fit max-h-fit opportunities-send  border-t border-slate-200 pt-6">
                                    <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'open-send-cv')"
                                            data-target="{{$opportunity->title}}"
                                            data-target-id="{{$opportunity->id}}"
                                            class="send-cv-btn text-primary-900  hover:bg-primary-900 hover:text-white dark:text-slate-200 dark:hover:bg-slate-700 px-3 py-1 rounded-lg border border-primary-900 dark:border-slate-200"
                                            type="button"
                                            title="{{__('see details of :title',['title'=>$opportunity->title])}}">
                                        {{__('send your resume')}}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
    <div>
        <x-main::input-error :messages="$errors->get('jobTitle')" class="mt-2"/>
        <x-main::input-error :messages="$errors->get('name')" class="mt-2"/>
        <x-main::input-error :messages="$errors->get('email')" class="mt-2"/>
        <x-main::input-error :messages="$errors->get('phone')" class="mt-2"/>
    </div>


    <x-modal name="open-send-cv" focusable>
        <div class="p-3" id="ModalCV">
            <div class="flex justify-between item" id="">
                <div class="flex gap-3 items-center justify-start">
                    <img src="{{toWebp('/uploads/logo/logo.png')}}" alt="استخدام در برسا نوین رای"
                         loading="lazy" fetchPriority="low" decoding="async" height="75" width="75">
                    <h3 id="modalTitle" class="!mb-0">
                        {{__('title')}}
                    </h3>
                </div>
                <button title="{{__('close')}}" role="button" type="button" @click="show=false">
                    <i class="tkicon cross fill-none stroke-red-700" size="18"></i>
                </button>
            </div>
            <hr class="my-3">
            <div id="modal-description" class="">
                <form action="{{route('occupations.demand.store')}}" method="POST" enctype="multipart/form-data"  class="formAction ">
                    @csrf
                    <input type="hidden" name="jobTitle" value="بدون عنوان" id="jobTitle">
                    <input type="hidden" name="opportunity" value="" id="opportunityId">
                    <div class="mb-6 grid gap-6 lg:grid-cols-2 ">
                        <div class="">
                            <div class="mb-6">
                                <x-input.label for="name" :value="__('name')"/>
                                <x-input.text id="name" class="block w-full" type="text" name="name" :value="old('name')" required autocomplete="name" placeholder="{{__('full name')}}"/>
                                <x-input.error :messages="$errors->get('name')" class="mt-2"/>
                            </div>
                            <div class="mb-6">
                                <x-input.label for="email" :value="__('email')"/>
                                <x-input.text id="email" class="block w-full" type="email" name="email" :value="old('email')" dir="ltr" required autocomplete="email" inputmode="email" placeholder="example@example.com"/>
                                <x-input.error :messages="$errors->get('email')" class="mt-2"/>

                            </div>
                            <div class="mb-6">
                                <x-input.label for="phone" :value="__('phone')"/>
                                <x-input.text id="phone" class="block w-full" type="tel" name="phone" :value="old('phone')" required dir="ltr" autocomplete="tel" inputmode="tel" placeholder="09XXXXXXXXX"/>
                                <x-input.error :messages="$errors->get('phone')" class="mt-2"/>
                            </div>
                        </div>

                        <div class="mb-6">
                            <div class="w-full max-w-md p-6">
                                <span class="h5"  >
                                    {{__('upload your resume')}}
                                </span>
                                <span class="text-xs text-blue-600 block my-3">فقط فرمت PDF با حجم کمتر 3MB قابل قبول است.</span>
                                <x-input.file-drag accept="application/pdf" name="file" data-id="send-cv"/>
                                <x-input.error :messages="$errors->get('file')" class="mt-2"/>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <x-buttons.primary type="submit" role="button" title="{{__('submit')}}">
                            {{__('send')}}
                        </x-buttons.primary>

                    </div>
                </form>
            </div>
        </div>
    </x-modal>
</div>
