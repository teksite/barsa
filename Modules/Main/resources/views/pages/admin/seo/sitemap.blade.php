<x-main::admin-editor-layout method="PATCH">
    @section('title' , __('edit :title',['title'=>__('sitemap')]))
    @section('header-description' , __("in this window you can edit the :title", ['title'=>__('seo site setting')]))
    @section('formRoute',route('admin.seo.sitemap.generate'))
    @section('hero-start-section')
        @if(\Illuminate\Support\Facades\File::exists(public_path('/sitemaps/sitemap.xml')))
            <a href="/sitemaps/sitemap.xml" target="_blank" class="regular flex items-center gap-3 text-sm">
                <i class="tkicon link" size="18" stroke-width="2"></i>
                <span dir="ltr">
                {{url('/sitemaps/sitemap.xml')}}
            </span>
            </a>
        @endif
            @if(\Illuminate\Support\Facades\File::exists(public_path('/sitemaps/indexSitemap.xml')))
                <a href="/sitemaps/indexSitemap.xml" target="_blank" class="regular flex items-center gap-3 text-sm">
                    <i class="tkicon link" size="18" stroke-width="2"></i>
                    <span dir="ltr">
                {{url('/sitemaps/sitemap.xml')}}
            </span>
                </a>
            @endif
    @endsection
    @section('main')
        <x-main::box>
            <p>
                {{__('to generate sitemap click on "create" button')}}
            </p>
            <p>
                {{__('if some links are missed, call your site admin to fix it')}}
            </p>
        </x-main::box>
    @endsection

</x-main::admin-editor-layout>
