@props(['open'=>true])
<x-main::accordion.single :title="__('link')" :open="$open">
   <div class="grid md:grid-cols-2 gap-3">
       <div>
           <x-main::input.label for="link_text" :value="__('text')"/>
           <x-main::input.text id="link_text" class="block w-full" name="link_text" :value="old('link_text') ?? isset($instance) ?  $instance->link_text : ''"/>
           <x-main::input.error :messages="$errors->get('link_text')" class="mt-2"/>
       </div>
       <div>
           <x-main::input.label for="link_url" :value="__('url')"/>
           <x-main::input.text id="link_url" class="block w-full" name="link_url" :value="old('link_url') ?? isset($instance) ?  $instance->link_url : ''"/>
           <x-main::input.error :messages="$errors->get('link_url')" class="mt-2"/>
       </div>
   </div>
</x-main::accordion.single>
