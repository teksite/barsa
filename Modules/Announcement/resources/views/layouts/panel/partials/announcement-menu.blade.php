<div class="flex items-stretch  gap-1 ">
    @if(request()->status)
        <x-main::link-header :title="__('all')" :href="route('panel.announcements.index')"  icon="list" class="flex items-center gap-1 text-blue-600"/>
    @endif
    @if(request()->status != 'seen')
        <x-main::link-header :title="__('seen')" :href="route('panel.announcements.index') .'?status=seen'" icon="eye"
                             class="flex items-center gap-1 text-blue-600"/>
    @endif
    @if(request()->status != 'unseen')
        <x-main::link-header :title="__('unseen')" :href="route('panel.announcements.index') .'?status=unseen'"
                             icon="eye-off" class="flex items-center gap-1 text-blue-600"/>
    @endif

</div>
