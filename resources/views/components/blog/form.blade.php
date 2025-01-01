@props(['instance'=>[]])
@can('admin')
    @isset($instance['url'])
        <div class="my-12 shadow p-6 border border-slate-200 rounded-lg">
            <div class="grid gap-6 md:grid-cols-2">
                <div class="bg-cover bg-center bg-no-repeat" style="background-image: url('{{$instance['featured_image']}}')">
                    <div class="w-full h-full bg-white/75 backdrop-blur flex items-center justify-center">
                        <div class="book-box max-w-fit">
                            <div class="book-container">
                                <div class="book">
                                    <img  width="300" height="600" alt="{{$instance['title']}}" loading="lazy" fetchpriority="low" decoding="async" src="{{$instance['featured_image']}}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    <div id="request-file-form">
                        <span class="h4 block">{{__('download')}} {{$instance['title']}}</span>

                        <x-form::layout id="10" data-for="file-download-box" classes="fromDownloadRequest"/>
                        <div id="file-download-box" data-target="{{base64_encode($instance['url'])}}"></div>
                    </div>
                </div>

            </div>
        </div>
    @endisset
@endcan
