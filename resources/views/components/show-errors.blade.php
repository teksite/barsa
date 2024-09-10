@if(isset($errors) && $errors->count())
    <ul class="fixed start-3 top-3 w-fit z-[201] space-y-1" id="errorLis t">
        @foreach ($errors->all() as $error)
            <li id="error-all-{{$loop->index}}"
                class="errorList-item error-item transition-all duration-150 flex justify-between gap-6 items-center errorList-item">
                <x-main::box
                    class="px-3 py-1 text-red-900 font-bold w-full flex items-center justify-between gap-6 text-sm border border-red-950">
                    <div class="flex gap-1 items-center">
                        <i class="tkicon exclamation-circle fill-none stroke-red-900"></i>
                        {{ $error }}
                    </div>
                    <button type="button" role="button" class="deleteItemBtn" target="error-all-{{$loop->index}}">
                        &times;
                    </button>
                </x-main::box>
            </li>
        @endforeach
    </ul>
@endif

