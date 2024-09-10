<x-client-layout :seo="$seo">

    <x-slot name="editAddressPage">{{route('admin.pages.edit',$page)}}</x-slot>

    <main id="page-content" class="event-page">
        <x-banner :title="$page->title" :image="$page->banner" :breadcrumb="$page->breadcrumb()"/>

        <section class="inner-container grid gap-12 lg:grid-cols-2 mt-24">
            <div>
                 {!! $page->body !!}
            </div>
            <section>
               <div class="p-6 rounded-lg border border-slate-200">
                   <h3>فرم ثبت نام</h3>
                   <x-forms.event-form id="3" title="{{$page->title}}"/>
               </div>

            </section>
        </section>
    </main>


</x-client-layout>
