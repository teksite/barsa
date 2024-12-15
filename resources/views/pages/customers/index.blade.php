<x-client-layout :seo="$seo">
    <x-slot name="editAddressPage">{{route('admin.customers.index')}}</x-slot>

    <main id="page-content" class="customers-all">
        <x-banner.big :title="__('customers')" image="{{'/uploads/images/pages/customers-banner.jpg'}}"
                      :breadcrumb="[__('customers')=>'']"/>
        <div class="my-24 inner-container">
            <p>
                {{__('over the years of its activity, Barsa Novin Ray has been able to gain the satisfaction of its customers in various fields by providing services and carrying out numerous projects')}}.

            </p>
            <p>
                {{__("Barsa's customers are active in various fields such as industries, petrochemicals, finance and banking, some of which are listed in the table below")}}.
            </p>
            <p class="text-red-600">
                *{{__('in the list below, security and military institutions have been removed due to some considerations')}}
                .
            </p>
        </div>
        <div class="w-11/12 mx-auto my-24">
            <span class="leading-6 font-bold text-2xl md:text-3xl mb-6 text-center block text-primary-900">
                {{__(':title list',['title'=>__('customers')])}}
            </span>
            <div class="grid gap-6 lg:grid-cols-3 xl:grid-cols-4" x-data="customerFilter()">
                <aside>
                    <div class="sticky top-12">
                        @foreach(\Modules\Customer\Models\CustomerAttributeTitle::all() as $title)
                            <div class="mb-6 border border-slate-200 rounded-lg p-3">
                            <span class="">
                                {{$title->title}}
                            </span>
                                <hr class="my-3">
                                <ul class="space-y-1">
                                    @foreach($title->values as $value)
                                        <li>
                                            <div class="flex items-center gap-3">
                                                <x-input.checkbox id="item-{{$value->id}}" :value="$value->value"
                                                                  name="filter[{{$title->title}}]"
                                                                  @change="toggleFilter('{{$title->title}}', '{{$value->value}}')"/>
                                                <x-input.label :value="$value->value" for="item-{{$value->id}}"
                                                               class="!mb-0 filterCustomerInput"/>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>

                            </div>

                        @endforeach
                        <button class="text-sm w-full block border border-gray-700 pxp-6 py-1 rounded" type="button"
                                role="button" title=" {{__('remove filters of :title' ,['title'=>$title->title])}}"
                                @click="resetFilters()">
                            {{__('remove filters')}}
                        </button>
                    </div>
                </aside>
                <div class="lg:col-span-2 xl:col-span-3 overflow-x-auto">
                    <table class="border-collapse table-auto w-full text-sm p border border-slate-200 overflow-x-auto">
                        <thead>
                        <tr>
                            <th class="border-b font-medium p-3 ">{{__('logo')}}</th>
                            <th class="border-b font-medium p-3">{{__('title')}}</th>
                            <th class="border-b font-medium p-3 ">{{__('field')}}</th>
                            <th class="border-b font-medium p-3 ">{{__('solutions')}}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($customers as $customer)
                            <tr
                                data-filter='{{ json_encode($customer->properties() , JSON_UNESCAPED_UNICODE)}}'
                                class="customerRow hover:bg-gray-50"
                                x-show="isVisible({{ json_encode($customer->properties(), JSON_UNESCAPED_UNICODE) }})">
                                <td class="border-b font-medium p-3">
                                    <img src="{{$customer->icon ?? $customer->featured_image}}"
                                         alt="{{__('logo') .' ' .$customer->title}}" width="50" height="50"
                                         loading="lazy" decoding="async" fetchPriority="low">
                                </td>
                                <td class="border-b font-medium p-3">
                                    {{$customer->title}}
                                </td>
                                @foreach($attributes as $attribute)
                                    <td class="border-b font-medium p-3 text-xs">
                                        {{isset($customer->properties()[$attribute->title]) ? implode(' , ' , $customer->properties()[$attribute->title]) : '-'}}
                                    </td>
                                @endforeach
                                <td class="border-b font-medium p-3">
                                    @if($customer->active)
                                        <a href="{{$customer->path()}}" class="regular">
                                            <i class="tkicon fill-none stroke-current" size="18" data-icon="eye"></i>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    @push('footerScripts')

        <script>
            function customerFilter() {
                return {
                    selectedFilters: {},

                    toggleFilter(title, value) {
                        if (!this.selectedFilters[title]) {
                            this.selectedFilters[title] = [];
                        }

                        if (this.selectedFilters[title].includes(value)) {
                            this.selectedFilters[title] = this.selectedFilters[title].filter(item => item !== value);
                            if (this.selectedFilters[title].length === 0) {
                                delete this.selectedFilters[title];
                            }
                        } else {
                            this.selectedFilters[title].push(value);
                        }
                    },

                    isVisible(filters) {
                        const selectedFilters = this.selectedFilters;
                        if (Object.keys(selectedFilters).length === 0) {
                            return true;
                        }

                        return Object.keys(selectedFilters).every(field => {
                            if (!filters[field]) return false;
                            return selectedFilters[field].some(value => filters[field].includes(value));
                        });
                    },
                    resetFilters() {
                        this.selectedFilters = {};
                        document.querySelectorAll('input').forEach(item => item.checked = false)

                    }
                };
            }
        </script>
    @endpush
</x-client-layout>
