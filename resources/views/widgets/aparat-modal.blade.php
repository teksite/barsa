@props(['inputs'])
@php
    $id = $inputs['attributes']['id'];
    try {
    $response = \Illuminate\Support\Facades\Http::get("https://www.aparat.com/etc/api/video/videohash/$id");
    if($response){
        $videoData=$response->json();
    $data = [
        'title' => $videoData['video']['title'],
        'video' => $videoData['video']['file_link'],
        'poster' => $videoData['video']['big_poster']
    ];
    }else{
        throw new Exception("Cannot connect to Api services of APARAT or the id($id) is wrong");
    }

 }catch (Exception $e){
        \Illuminate\Support\Facades\Log::error($e);
 }

@endphp
@isset($data)
<div x-data="{ modalOpen: false }" @keydown.escape.window="modalOpen = false" class="relative z-50 w-auto h-auto">
    <button @click="modalOpen = true" class="inline-flex items-center justify-center bg-white border rounded-md hover:bg-neutral-100 active:bg-white focus:bg-white focus:outline-none focus:ring-2 focus:ring-neutral-200/60 focus:ring-offset-2 disabled:opacity-50 disabled:pointer-events-none">
        <img src="{{$data['poster']}}" alt="{{$data['title']}}" width="600" height="400" class="w-full h-full mx-auto">
    </button>
    <template x-teleport="body">
        <div x-show="modalOpen" class="fixed top-0 left-0 z-[99] flex items-center justify-center w-screen h-screen"
             x-cloak>
            <div x-show="modalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-300"
                 x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="modalOpen = false"
                 class="absolute inset-0 w-full h-full bg-black bg-opacity-40"></div>
            <div x-show="modalOpen" x-trap.inert.noscroll="modalOpen" x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="relative w-full py-6 bg-white px-7 sm:max-w-lg lg:max-w-2xl xl:max-w-5xl rounded-lg"
                 x-init="$watch('modalOpen', value => { if (!value) { $refs.video.pause(); } })">
                <div class="flex items-center justify-between pb-2">
                    <span class="h4">
                        {{$data['title']}}
                    </span>
                    <button @click="modalOpen = false"
                            class="absolute top-0 end-0 flex items-center justify-center w-8 h-8 text-gray-600 rounded-full hover:text-gray-800 hover:bg-gray-50">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <div class="relative w-auto">
                    <video x-ref="video" src="{{$data['video']}}" controls preload="none" class="mx-auto"
                           poster="{{$data['poster']}}"></video>
                </div>
            </div>
        </div>
    </template>
</div>
@else
<p>مشکلی در بارگژاری ویدیو پیش آمده است لطفا دوباره تلاش کنید و یا این مورد را به تیم پشتیبانی وب سایت اطلاع دهید</p>
@endisset
