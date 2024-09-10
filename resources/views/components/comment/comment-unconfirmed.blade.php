@props(['model'])
@auth()
    @if(auth()->user()->comments()->where('model_type' , get_class($model))->whereConfirmed(false)->count())
        <div class="opacity-50 border border-slate-200 rounded p-3">
            <h3>{{__('your pending comments')}}</h3>
            <ul class="space-y-3">
                @foreach(auth()->user()->comments()->where('model_type' , get_class($model))->whereConfirmed(false)->limit(5)->get() as $comment)
                    <li class="break-all text-gray-500 p-1 border border-slate-300 border-dotted">
                        {{$comment->message}}
                    </li>
                @endforeach
            </ul>
            <hr class="my-3">
        </div>
    @endif
@endauth
