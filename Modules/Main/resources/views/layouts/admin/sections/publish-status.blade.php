<x-main::accordion-editor :title="__('publish status')" :open="$open">
        <x-main::input-select id="publish-status" class="block mt-1 w-full"
                              name="status">
            @foreach(\Modules\Main\Enums\PublishStatusEnum::cases() as $case)
                <option {{isset($instance) && $instance->status->value == $case->value ? 'selected' : ''}}
                        value="{{$case->value}}">{{__($case->value)}}</option>
            @endforeach
        </x-main::input-select>
        <x-main::input-error :messages="$errors->get('status')" class="mt-2"/>
</x-main::accordion-editor>
