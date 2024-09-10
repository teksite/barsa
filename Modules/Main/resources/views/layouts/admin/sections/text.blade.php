@props(['name'=>'body' ,'column'=>'body', 'title'=>'body' ,'open'=>true])
<x-main::accordion-editor :title="$title" :open="$open">
  <x-main::input-textarea id="body-{{$name}}" class="block w-full" name="{{$name}}" rows="3">{{old($name) ?? $instance->$column ?? ''}}</x-main::input-textarea>
  <x-main::input-error :messages="$errors->get($name)" class="mt-2"/>
</x-main::accordion-editor>
