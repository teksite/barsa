@props(['data'=>[] ,'pageTitle'=>null])
@isset($data['file_url'])
    <div class="my-12 shadow p-6 bordering rounded-lg" id="formToDownload">
        <div class="grid gap-6 md:grid-cols-2">
            @isset($data['image'])
            <div class="bg-cover bg-center bg-no-repeat" style="background-image: url('{{$data['image']}}')">
                <div class="w-full h-full bg-white/50 backdrop-blur flex items-center justify-center">
                    <div class="book-box max-w-fit">
                        <div class="book-container">
                            <div class="book">
                                <img  width="300" height="600" alt="{{$data['title']}}" loading="lazy" fetchpriority="low" decoding="async" src="{{$data['image']}}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endisset
            <div>
                <div id="request-file-form">
                    @isset($data['title'])
                        <span class="h4 block">{{$data['title']}}</span>
                    @endisset
                    {!! $data['content'] !!}
                    <x-questionnaire::form-layout form="10" data-for="file-download-box" classes="fromDownloadRequest" :page="$pageTitle" />
                    <div id="file-download-box" data-target="{{base64_encode($data['file_url'])}}"></div>
                </div>
            </div>
        </div>
    </div>
@endisset
