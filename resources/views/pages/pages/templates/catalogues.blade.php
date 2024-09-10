<x-client-layout :seo="$seo">

<x-slot name="editAddressPage">{{route('admin.pages.edit',$page)}}</x-slot>

    <main id="page-content" class="about-page">

        <x-banner :title="$page->title" :image="$page->banner" :breadcrumb="$page->breadcrumb()"/>

        <x-box class="!p-0 inner-container my-24 relative ">
            <table class="border-collapse table-auto w-full text-sm p">
                <thead class="border-b border-slate-200">
                <tr>
                    <th class="p-3">
                        #
                    </th>
                    <th class="p-3">
                        {{__('title')}}
                    </th>
                    <th class="p-3">
                        {{__('download')}}
                    </th>
                </tr>
                </thead>
                 @foreach(\Modules\Catalog\Models\Catalog::all() as $catalogue)
                        <tr class="transition-all hover:bg-gray-200 dark:hover:bg-blue-900 hover:shadow-lg">
                            <td class="p-3">
                                {{$loop->index + 1}}
                            </td>
                            <td class="p-3">
                                {{$catalogue->title}}
                            </td>

                            <td class="p-3">
                                <div
                                    class="action-col">
                                    <a href="{{$catalogue->file}}" download
                                       title="{{__('download :title' ,['title'=>$catalogue->title])}}" class="regular">
                                        <i class="tkicon download stroke-current fill-none" icon-class="inline"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach


            </table>
            <i class="tkicon circle-texture fill-gray-300  absolute -z-10 -start-6 -top-8" view-box="0 0 67 67"
               size="67"></i>
            <i class="tkicon circle-texture fill-gray-300  absolute -z-10 -end-6 -bottom-8" view-box="0 0 67 67"
               size="67"></i>
        </x-box>

    </main>


</x-client-layout>
