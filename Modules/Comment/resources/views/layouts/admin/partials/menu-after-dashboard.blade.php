@can('comment-edit')
    @php($count=\Modules\Comment\Models\Comment::query()->where('confirmed',false)->count())
    <x-main::nav-link title="{{__('comments')}} <span class='leading-none text-xs bg-red-600 p-0.5 rounded aspect-square text-white'>{{$count}}</span>" icon="comment"  :active="request()->routeIs('admin.comments.index')" :href="route('admin.comments.index')" class="my-6"/>

@endcan
