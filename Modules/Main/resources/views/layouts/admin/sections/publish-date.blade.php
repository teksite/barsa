@props(['open'=>true])
<x-main::accordion-editor :title="__('publishing date')" :open="$open">
    <p class="text-sm">
        * {{__('to publish in a specified date, change the publish status to postpone')}}.
    </p>
    <x-main::input-time type="datetime-local" name="publish_at" :value="old('publish_at') ?? $instance->publish_at ?? ''" class="block w-full"/>

    <x-main::input-error :messages="$errors->get('publish_at')" class="mt-2"/>
</x-main::accordion-editor>
