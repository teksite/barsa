@props(['inputs'])
@php
$idsArray=isset($inputs['attributes']['ids']) ? explode(',',$inputs['attributes']['ids']) : [];
$videos=[];
foreach ($idsArray as $id){
    $videosData=\Illuminate\Support\Facades\Http::get("https://www.aparat.com/etc/api/video/videohash/$id")->json();
    $videos[]=['title'=>$videosData['video']['title'] ,'video'=>$videosData['video']['file_link'] , 'poster'=>$videosData['video']['big_poster']];
}
 @endphp
@foreach($videos as $video)
    <div>
        button

    </div>
@endforeach
