<x-lareon::admin-layout>
    @section('title', __('maintenance mode'))
    @section('description', __('on this page, you can enable or disable Maintenance Mode for the website'))
    <div class="gap-6 grid md:grid-cols-2">
        <div>
            <div class="flex items-center justify-start gap-3 bordering p-3 rounded-lg mb-12">
                <div>
                <span class="relative flex size-3">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full {{$isDown ? 'bg-red-400': 'bg-green-600'}} opacity-75"></span>
                    <span class="relative inline-flex size-3 rounded-full {{$isDown ? 'bg-red-500': 'bg-green-600'}}"></span>
                </span>
                </div>
                <div class="">
                    <p class="font-bold {{$isDown ? 'text-red-600' : 'text-green-600'}}">
                        {{__($isDown ? 'the app is down' : 'the app is up')}}
                    </p>
                </div>
            </div>
            <x-lareon::box>
                <form action="{{route('admin.settings.maintenance.update')}}" method="post">
                    @csrf
                    @method('PATCH')
                    <p class="mb-6">
                        {{__("if you enter a secret code, the application will be put into maintenance mode (and any new code will replace the previous one); if you leave it empty, the application will return to normal mode")}}.
                    </p>
                    <p class="mb-6">
                        {{__("you can access the website using this address even when it is in maintenance mode")}}.
                        {{url('{secrete-code}')}}
                    </p>


                    <div>
                        <x-lareon::sections.text :value="old('secret')" :title="__('secret code')" name="secret" :placeholder="__('write a :title',['title'=>__('secret code') ])" :required="false"/>
                        <x-lareon::button.solid color="update" type="submit">
                            {{__('update')}}
                        </x-lareon::button.solid>
                    </div>
                </form>
            </x-lareon::box>
        </div>
    </div>
</x-lareon::admin-layout>
