<div class="flex gap-3 items-center justify-center">
    @foreach(\Modules\SocialAuthentication\Enum\SocialTypes::cases() as $item)
        @if(\Modules\Main\Models\Setting::getData($item->value."_authentication" ,"stance") =='on')
            <a href="{{route('auth.social.redirect')}}?type={{$item->value}}"
               title="{{__('by :name',['name'=>__($item->value)])}}">
                <img src="{{asset('admin/images/'.$item->value.'-icon.svg') }}"
                     alt="{{__('by :name',['name'=>__($item->value)])}}" width="35" height="35">
            </a>
        @endif
    @endforeach
</div>
