<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.blog.posts.edit',$post)}}</x-slot>
    <article class="inner-container-wide my-12">
        @include('layouts.client.partials.blog.top-section' ,['post'=>$post])
        {!! $slot ?? '' !!}
    </article>
    <div class="inner-container">
        <x-comment.section :model="$post"/>
    </div>
</x-client-layout>
