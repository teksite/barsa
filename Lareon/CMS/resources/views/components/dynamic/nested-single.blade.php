@props(['title', 'name', 'value' => [] ,'open'=>false ,'accordion'=>true])
<x-lareon::accordion.box :title="$title" :open="$open" :accordion="$accordion">

<fieldset class="fieldset">
    <legend class="legend">
        {{ $title }}
    </legend>

    <div
        x-data="{
            items: @js($value),
            addItem() {
                this.items.push({ title: '', subs: [] });
            },

            removeItem(i) {
                this.items.splice(i, 1);
            },

            addSub(i) {
                this.items[i].subs.push('');
            },

            removeSub(i, j) {
                this.items[i].subs.splice(j, 1);
            }
        }"
        class="space-y-4"
    >
        <template x-for="(item, i) in items" :key="i">
            <div class="border border-zinc-400 p-3 rounded bg-gray-50">

                <div class="flex justify-between items-center mb-2">
                    <label class="text-xs font-medium text-gray-600"
                           x-text="`{{ __('item') }} #${i+1}`"></label>

                    <button type="button" class="text-red-600 text-xl"
                            @click="removeItem(i)">
                        &times;
                    </button>
                </div>

                <x-lareon::input.text class="block w-full" x-model="item.title" x-bind:name="`{{ $name }}[${i}][title]`"/>

                <div class="mt-3 ps-6 border-s border-zinc-400">

                    <template x-for="(sub, j) in item.subs" :key="j">
                        <div class="flex gap-3 mb-2 items-center">
                            <x-lareon::input.text class="block w-full" x-bind:name="`{{ $name }}[${i}][subs][${j}]`" x-model="item.subs[j]"/>

                            <button type="button" class="text-red-600" @click="removeSub(i, j)">
                                &times;
                            </button>
                        </div>
                    </template>

                    <button type="button" class="text-blue-700 text-sm" @click="addSub(i)">
                        + {{ __('add sub item') }}
                    </button>
                </div>
            </div>
        </template>

        <!-- دکمه افزودن آیتم -->
        <x-lareon::button.solid type="button" @click="addItem()">
            + {{ __('add item') }}
        </x-lareon::button.solid>

    </div>
</fieldset>
</x-lareon::accordion.box>
