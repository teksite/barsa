<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.pages.edit',$page)}}</x-slot>
    <main id="page-content" class="catalog-page">
        <x-banner.big :title="$page->title" :image="$page->banner" :breadcrumb="$page->breadcrumb()"/>
        <div class="inner-container">
            @if($page->body)
                <div class="mt-12">
                    {!! $page->body !!}
                </div>
            @endif
            <x-box class="!p-0 my-24 relative">
                <table class="border-collapse table-auto w-full text-sm">
                    <thead class="border-b border-slate-300">
                    <tr class="text-xs">
                        <th class="p-3 text-start">
                            #
                        </th>
                        <th class="p-3 text-start">
                            {{__('title')}}
                        </th>
                        <th class="p-3 text-start">
                            {{__('file')}}
                        </th>
                    </tr>
                    </thead>
                    <tbody class="text">
                    @foreach(\Lareon\Modules\Catalog\App\Models\Catalog::all() as $catalog)
                        <tr class="transition-all hover:bg-slate-100">
                            <td class="p-3">
                                {{$loop->iteration}}
                            </td>
                            <td class="p-3">
                                {{$catalog->title}}
                            </td>
                            <td class="p-3">
                                <div
                                    class="action-col">
                                    <a href="{{$catalog->file}}" download
                                       title="{{__('download :title' ,['title'=>$catalog->title])}}" class="link-secondary">
                                        <i class="tkicon stroke-current fill-none" data-icon="cloud-download"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>


                </table>
                <i class="tkicon fill-gray-200 stroke-gray-200 stroke-1 absolute -z-10 -start-6 -top-8 hidden md:block " data-icon="circle-texture" size="60"></i>
                <i class="tkicon fill-gray-200 stroke-gray-200 stroke-1 absolute -z-10 -end-6 -bottom-8 hidden md:block " data-icon="circle-texture" size="60"></i>
            </x-box>
        </div>
    </main>


</x-client-layout>
