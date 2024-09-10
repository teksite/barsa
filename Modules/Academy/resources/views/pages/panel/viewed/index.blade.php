<x-main::panel-layout>
    @section('title',__('available courses'))
    @section('hero-start')
        <h2>
            {{__('visited :title',['title'=>__('episodes')])}}
        </h2>
    @endsection
    @section('hero-end')

    @endsection

    <section>
            @if($episodes->count())
                <ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                    @foreach($episodes as $episode)
                        <li>
                            <x-main::box class="!p-0 overflow-hidden">
                                <img src="{{$episode->featured_image}}" alt="{{$episode->title}}" class="900" height="600" class="w-full h-auto" loading="lazy">
                                <h3 class="text-center mt-3">
                                    <a href="{{$episode->path()}}">
                                        {{$episode->title}}
                                    </a>
                                </h3>

                                <hr class="my-3">
                                <div class="flex gap-3 items-center p-3">
                                    @php
                                        $percentView=0.1;
                                            if($episode->time != '0'){
                                                $percentView = ($episode->pivot->time / $episode->duration) * 100;
                                                             $percentView = $percentView >= 100 ? '100' : (integer)floor($percentView);
                                            }
                                    @endphp
                                    <div class="w-full bg-slate-300 rounded-full h-1 dark:bg-slate-100"  title="{{$percentView}}%">
                                        <div class="{{$episode->pivot->stance == 'ended'? 'bg-green-700' : 'bg-blue-600'}} h-1 rounded-full" style="width:{{$percentView}}%"></div>
                                    </div>
                                    <span class="w-fit min-w-fit {{$episode->pivot->stance == 'ended'? 'text-green-700' : 'text-blue-600'}} text-xs">
                            {{__($episode->pivot->stance)}}
                         </span>
                                </div>
                            </x-main::box>
                        </li>
                    @endforeach

                </ul>
            @else
                <div>
                    <p class="text-center">
                        {{__('no item has been found')}}.
                    </p>
                </div>
            @endif
        </section>

</x-main::panel-layout>
