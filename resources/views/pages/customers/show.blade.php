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
            @if($customer->quote)
                    <x-box class="grid gap-6 md:grid-cols-2 items-center mb-12 relative">
                        <div class="p">
                            {!! $customer->quote !!}
                        </div>
                        <div>
                            @if($customer->video)
                                <video controls src="{{$customer->video}}"
                                       poster="{{$customer->featured_image ?? $customer->icon}}"></video>
                            @endif
                        </div>
                    <i class="tkicon circle-texture fill-gray-300 absolute -z-10 -end-6 -top-8 hidden md:block" view-box="0 0 67 67" size="67"></i>
                    <i class="tkicon circle-texture fill-gray-300 absolute -z-10 -start-8 -bottom-6 hidden md:block" view-box="0 0 67 67" size="67"></i>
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
