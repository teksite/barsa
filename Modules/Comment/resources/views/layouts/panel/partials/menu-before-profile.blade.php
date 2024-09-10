@can('client-comment-read')
        <x-main::nav-link :title="__('comments')" icon="comment" :href="route('panel.comments.index')" class="my-6"/>
@endcan
