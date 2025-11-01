@props(['pageTitle'=>null])
<section class="inner-container grid md:grid-cols-2 gap-6 items-center">
    <div>
          <span class="h2 block mb-3">
                {{__('challenge us')}}
          </span>
        <p>
            {{__('you’re just one step away from a smarter way to manage your organization')}}!
        </p>
        <p>
            {{__('fill out the form beside, and our experts will contact you shortly to offer the best solution')}}
        </p>
        <img src="{{'/uploads/images/software/challenge.svg'}}" class="my-3" alt="{{__('request demo form')}}" type="image/svg+xml" width="400" height="200" fetchpriority="low" loading="lazy" decoding="async">
    </div>
    <div class="">
        <x-box class="border border-slate-200 rounded-lg bg-white shadow p-6">
            <h2>
                {{__('request demo form')}}
            </h2>
            <x-questionnaire::form-layout form="9" :page="$pageTitle" />
        </x-box>
    </div>
</section>
