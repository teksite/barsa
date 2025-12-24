<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.pages.edit',$page)}}</x-slot>
    <main id="page-content" class="contact-page">
                <x-banner.big :title="$page->title" :image="$page->banner" :breadcrumb="$page->breadcrumb()"/>
        <section class="mt-12 mb-24 inner-container">
            @if($page->body)
                <div class="mb-12">
                    {!! $page->body !!}
                </div>
            @endif
            @isset($extra['customers'])
                @isset($extra['customers']['title'])
                    <h2 class="text-center">
                        {{$extra['customers']['title']}}
                    </h2>
                    @endisset
                @if(isset($extra['customers']['items']) && count($extra['customers']['items']))
                    <ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                        @foreach($extra['customers']['items'] as $item)
                            <li>
                                <x-box {{--class="grid gap-3 lg:grid-cols-2 items-center"--}}>
                                    <div>
                                        @isset($item['title'])
                                            <h3 class="mb-0">
                                                {{$item['title']}}
                                            </h3>
                                        @endisset
                                        @isset($item['caption'])
                                            <p class="text-zinc-600 text-sm">
                                                {{$item['caption']}}
                                            </p>
                                        @endisset
                                      <p>
                                          {!! $item['content'] ?? '' !!}
                                      </p>

                                    </div>
                                    <div>
                                        {!! $item['video'] !!}
                                    </div>
                                </x-box>
                            </li>
                        @endforeach
                    </ul>
                @endif
            @endif
        </section>
    </main>
</x-client-layout>
