@can('client-course-read')
        <x-main::nav-link :title="__('available courses')" icon="education" :href="route('panel.courses.available')" class="my-6" :active="request()->routeIs('panel.courses.available')"/>
        <x-main::nav-link :title="__('visited episodes')" icon="video" :href="route('panel.courses.episodes.views')" class="my-6" :active="request()->routeIs('panel.courses.episodes.views')"/>
@endcan
