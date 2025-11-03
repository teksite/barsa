@php use Lareon\Modules\Customer\App\Models\Customer; @endphp
@props(['customers'=>[] ,'count'=>8 ,'title'=>__('trusted by :title organizations', ['title'=>'+1000'])])
@php
    $customerItems= count($customers) ?
    Customer::query()->select(['title','icon','featured_image'])->whereIn('id',$customers)->inRandomOrder()->limit($count ?? 8)->get():
    Customer::query()->select(['title','icon','featured_image'])->inRandomOrder()->limit($count ?? 8)->get()
@endphp
<section class="inner-container">
    <h2 class="text-center !mb-12">
        {{$title}}
    </h2>
    <div dir="rtl" class="swiper" id="customersSoftware">
        <ul class="swiper-wrapper">
            @foreach($customerItems as $customer)
                <li class="swiper-slide">
                    <figure class="group">
                        <img src="{{$customer->icon}}" alt="{{$customer->title}} - {{__('customer')}}" width="50"
                             height="50" class="mx-auto" loading="lazy" fetchpriority="low" decoding="async">
                        <figcaption class="p text-sm !text-center mx-auto">
                            {{$customer->title}}
                        </figcaption>
                    </figure>
                </li>
            @endforeach
        </ul>
    </div>

    <div class="text-center mt-6">
        <a class="link-regular regular font-bold"
           href="{{route('customers.index')}}">{{__('all :title' ,['title'=>__('customers')] )}}</a>
    </div>
</section>
