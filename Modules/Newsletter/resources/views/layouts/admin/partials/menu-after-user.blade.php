@can('newsletter-read')
    <x-main::aside.link :title="__('newsletter')" icon="newsletter" :href="route('admin.newsletters.emails.index')" class="mt-3  mb-3" :active="request()->routeIs('admin.newsletters.*')"/>
@endcan
