<x-client-layout >
{{--    <x-slot name="editAddressPage">{{route('admin.pages.edit',$page)}}</x-slot>--}}

    <main id="page-content" class="diploma-page">

{{--        <x-banner.big :title="$page->title" :image="$page->banner" :breadcrumb="$page->breadcrumb()"/>--}}

        <section class="md:mt-24 mb-3 md:mb-24">
            <search class="inner-container">
                <form >
                    <x-input.text type="text" name="search" />
                </form>
            </search>
            @if($certificates->count())
                    @foreach($certificates as $mine=>$certificateCol)
                    @foreach($certificateCol as $certificate)
                        <div>
                            <object src="{{url('/uploads/diplomas/'.$certificate)}}" style="width:600px; height:500px;" frameborder="0"></object>

                        </div>
                    @endforeach
                    @endforeach
            @endif

        </section>


    </main>


</x-client-layout>
