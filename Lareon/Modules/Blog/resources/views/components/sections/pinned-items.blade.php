@props(['items'])

@if($items->count())
    <div id="pinnedBox" class="list-group col space-y-6">
        @foreach($items as $item)
            <div class="list-group-item x-box p-6 " id="post_{{$item['post_id']}}">
                <input type="hidden" name="post_id[]" value="{{$item['post_id']}}">
                <div class="flex gap-3">
                    <p class="w-full">
                        {{$item['title']}}
                    </p>
                    <button class="text-red-700 font-semibold w-fit min-w-fit" role="button" type="button"
                            ondblclick="document.getElementById('post_{{$item['post_id']}}').remove()">
                        X
                    </button>
                </div>
            </div>

        @endforeach
    </div>
@endif
