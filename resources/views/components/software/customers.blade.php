<section class="inner-container">
    <h2 class="text-center">
        {{__('trusted by +1000 organizations')}}
    </h2>
    <div dir="rtl" class="swiper" id="customersSoftware">
        <ul class="swiper-wrapper">

            @foreach(\Lareon\Modules\Customer\App\Models\Customer::query()->select(['title','icon'])->whereNotNull('icon')->inRandomOrder()->limit(8)->get() as $customer)
                <li class="swiper-slide">
                    <figure class="group">
                        <img src="{{$customer->icon}}" alt="{{$customer->title}} مشتری برسا نوین رای" width="50" height="50" class="mx-auto" loading="lazy" fetchpriority="low" decoding="async">
                        <figcaption class="p text-sm !text-center mx-auto">
                            {{$customer->title}}
                        </figcaption>
                    </figure>
                </li>
            @endforeach
        </ul>
    </div>

    <div class="text-center mt-12">
        <a class="link-regular regular font-bold"
           href="{{route('customers.index')}}">{{__('all :title' ,['title'=>__('customers')] )}}</a>
    </div>
</section>
