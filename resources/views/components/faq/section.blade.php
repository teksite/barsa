@props(['faq' =>[] ,'class'=>'py-12 inner-container'])
{{--FAQ--}}
@if(count($faq) )
    <section class="{{$class}}">
        <div class="p-3 grid gap-12 lg:grid-cols-3">
            <div>
                <h2 class="!mb-12">
                    {{__('your frequently question')}}
                </h2>
                <x-box class="h-fit w-full p-6 relative">
                    <h3>
                        {{__('do you need guides?')}}
                    </h3>
                    <p class="">
                        {{__('if your questions are not answered in the page, you can contact our colleagues')}}.
                    </p>
                    <div class="flex items-center justify-end">
                        <x-link.outline size="md" color="teal" href="/contact-us" target="_blank" :title="__('contact :title',['title'=>__(config('app.name'))])" >
                            {{__('contact us')}}
                        </x-link.outline>
                    </div>
                    <i class="tkicon !stroke-none !fill-zinc-300 absolute -z-10 -start-8 -bottom-8" data-icon="circle-texture" size="67"></i>
                </x-box>
            </div>
            <div class="lg:col-span-2">
                <x-faq.accordion :data="$faq" active="0"/>
            </div>
        </div>
    </section>
@endif
