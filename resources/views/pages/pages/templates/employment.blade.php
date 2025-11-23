<x-client-layout :seo="$seo">
    @php
        $opportunities=cache()->get('jobOpportunities') ?? \Lareon\Modules\Employment\App\Models\Vacancy::whereIn('status',[\Lareon\Modules\Employment\App\Enums\VacancyStatusEnum::OPENED,\Lareon\Modules\Employment\App\Enums\VacancyStatusEnum::CLOSED])->with('seo')->orderBy('status','ASC')->orderBy('order')->get();
           $itemList = \Spatie\SchemaOrg\Schema::ItemList();
           $position = 1;
          $items=[];
          $openedOpportunities=$opportunities->filter(fn($item)=>$item->status ===\Lareon\Modules\Employment\App\Enums\VacancyStatusEnum::OPENED);
           foreach ($openedOpportunities as $opportunity){
               if ($opportunity->seo && $opportunity->seo?->schema){
                    $schemaObject =(new \Lareon\Modules\Seo\App\Services\SchemaGeneratorService($opportunity))->generate(false);

                    $listItem = \Spatie\SchemaOrg\Schema::ListItem()
                    ->position($position)
                    ->item($schemaObject);

                     $items[]=$listItem;

                     $position++;
               }
           }
           $itemList->itemListElement($items);

    @endphp
    @push('seoScripts')
        {!! isset($itemList) ?  $itemList?->toScript() : null!!}
    @endpush
    <x-slot name="editAddressPage">{{route('admin.pages.edit',$page)}}</x-slot>
    <main id="page-content" class="jobOpportunities-page">
        <section class="my-24 inner-container ">
            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    {!! $page->body !!}
                    <div class="text-center mt-6">
                        <x-link.outline size="md" href="#formOpp"
                                        :title="__('see all :title' ,['title'=>__('opportunities')])"
                                        class="flex gap-3 items-center">
                            <i class="tkicon stroke-2 animate-bounce" data-icon="arrow-down" size="16"></i>
                            {{__('see all :title' ,['title'=>__('opportunities')])}}
                        </x-link.outline>

                    </div>
                </div>

                <div>
                    <img src="{{$page->featured_image}}" alt="فرصت های شغلی برسا نوین رای" width="600" height="400"
                         loading="lazy" fetchpriority="high" decoding="sync" class="rounded-4xl">
                </div>
            </div>

            @if(isset($extra['benefits']))
                <div class="my-24">
                    @isset($extra['benefits']['title'])
                        <h2 class="text-center">
                            {{$extra['benefits']['title']}}
                        </h2>
                    @endisset
                    @isset($extra['benefits']['content'])
                        {!! $extra['benefits']['content'] !!}
                    @endisset
                    <ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                        @foreach($extra['benefits']['items'] ?? [] as  $items)
                            <li>
                                <x-box class="">
                                    <figure class="text-center font-semibold text-sm">
                                        <img src="{{$items['image']}}" alt="{{$items['title']}}"
                                             width="100" height="100" loading="lazy" fetchPriority="low"
                                             decoding="async" class="mb-3 mx-auto">
                                        <figcaption class="text-center mx-auto text-zinc-600">
                                            {{$items['title']}}
                                        </figcaption>
                                    </figure>
                                </x-box>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mt-12" id="formOpp">
                <h3 class="text-center">
                    {{__('available job opportunities')}}
                </h3>
                <x-opportunities.table :opportunities="$opportunities"/>
                <x-opportunities.accordion :opportunities="$opportunities"/>
                <div class="flex items-center justify-center mt-12">
                    <x-opportunities.form :opportunities="$opportunities"/>
                </div>

            </div>
            <hr class="my-12 border-zinc-300">
            <div class="">
                <p class="text-center">
                    {{__('if you have any questions about recruitment or collaboration with :title, you can contact us through the following ways',['title'=>__(config('app.name'))])}}
                </p>
                <nav class="flex flex-col md:flex-row items-center justify-center gap-6">
                    <a href="mailto:hr@barsasoft.com" class="regular flex gap-3 item justify-center p-3 rounded-lg">
                        <i class="tkicon" data-icon="mail"></i>
                        hr@barsasoft.com
                    </a>
                    <a href="mailto:hr@barsasoft.com" class="regular flex gap-3 item justify-center p-3 rounded-lg">
                        <i class="tkicon" data-icon="phone"></i>
                        021-43000090 (داخلی 101)
                    </a>
                </nav>
            </div>
        </section>
    </main>

</x-client-layout>
