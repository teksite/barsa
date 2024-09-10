


<div class="flex flex-col gap-6 items-center justify-center p-3">
    <div class="flex items-center gap-3 text-center">
        <div>
            <h1 class="!mb-0 text-white">
                {{config('app.name')}}
            </h1>
        </div>
        <x-logo-project :title="config('app.name')" class="w-16 bg-white p-1 rounded"/>
    </div>
    <nav class="">
        <ul class="flex items-center justify-center md:justify-end gap-6">
            <li>
                <a href="tel:+989126037279" title="{{__('phone')}}">
                    <i class="tkicon phone stroke-gray-200 dark:stroke-gray-200 fill-none"></i>
                </a>
            </li>
            <li>
                <a href="mailto:info@teksite.net" title="{{__('email')}}">
                    <i class="tkicon email stroke-gray-200 dark:stroke-gray-200 fill-none"></i>
                </a>
            </li>
            <li>
                <a href="https://wa.me/989960820360" title="{{__('whatsapp')}}">
                    <i class="tkicon whatsapp stroke-gray-200 dark:stroke-gray-200 fill-none"></i>
                </a>
            </li>
            <li>
                <a href="https://instagram.com/teksite_" title="{{__('instagram')}}">
                    <i class="tkicon instagram stroke-gray-200 dark:stroke-gray-200 fill-none"></i>
                </a>
            </li>

        </ul>
    </nav>
</div>
