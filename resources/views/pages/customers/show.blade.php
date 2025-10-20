<x-client-layout :seo="$seo">
<x-slot name="editAddressPage">{{route('admin.customers.edit',$customer)}}</x-slot>
    <main id="page-content" class="customers-all">
        <section class="my-24 inner-container">
            <div class="flex items-center gap-3 mb-6">
                <img src="{{$customer->icon}}" alt="" width="50" height="50">
                <h1 class="mb-0">
                    {{$customer->title}}
                </h1>
            </div>
            @if($customer->excerpt)
               <div class="mb-12">
                   <p>
                       {{$customer->excerpt}}
                   </p>
               </div>
            @endif
            @if($customer->quote)
                <x-box class="grid gap-6 md:grid-cols-2 items-center mb-12 relative">
                        <blockquote class="p">
                        {!! $customer->quote !!}
                        </blockquote>
                    <div>
                        @if($customer->video)
                            <video controls src="{{$customer->video}}" poster="{{$customer->featured_image ?? $customer->icon}}" class="mx-auto md:me-0 ms-auto"></video>
                        @endif
                    </div>
                <i class="tkicon fill-gray-200 stroke-none absolute -z-10 -start-8 -top-6 hidden md:block" data-icon="quote-end" size="67"></i>
                </x-box>
            @endif
            <div>
                @foreach($customer->properties() as $title=>$values)
                    <div class="flex gap-3 items-center border-b border-dotted p-3">
                            <span class="min-w-fit w-64 p font-bold">
                                {{$title}}
                            </span>
                        <div>
                            <ul class="px-3 p list-disc flex flex-wrap gap-3 list-inside">
                                @foreach($values as $value)
                                    <li>{{$value}}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                @endforeach
            </div>
            @if($customer->body)
                <div class="p mt-12">
                    {!! $customer->body !!}
                </div>

            @endif

        </section>

    </main>


</x-client-layout>
