<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.blog.posts.edit',$post)}}</x-slot>
    <article class="inner-container-wide my-12">
        @include('pages.blog.partials.top-section' ,['post'=>$post])
        {!! $slot ?? '' !!}
    </article>
</x-client-layout>
