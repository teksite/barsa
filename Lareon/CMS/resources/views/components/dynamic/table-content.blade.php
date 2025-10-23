@props(['title', 'name','value'=>[], 'placeholder'=>null, 'required'=>false ,'open'=>false ,'accordion'=>false])
@php
    use Illuminate\Support\Str;
    $randomItem = rand(100,9999) . Str::random(6) . rand(100,9999);
    $headings = isset($value['items']['titles']) ? "'".implode("','",$value['items']['titles'])."'" : '';;
    $items = $value['items']['options'] ?? [];


@endphp

<x-lareon::accordion.box :title="__($title)" :open="$open" :accordion="$accordion">
    <section>
      <div>
          <div class="grid gap-3 md:grid-cols-2">
              <div>
                  <x-lareon::input.label :title="__('title')" :for="'dynamic_title-'.$randomItem"/>
                  <x-lareon::input.text name="{{$name}}[title]" :id="'dynamic_title-'.$randomItem"
                                        class="block w-full" :value="$value['title'] ?? ''"/>
              </div>

              <div>
                  <x-lareon::input.label :title="__('image')" :for="'dynamic_image-'.$randomItem"/>
                  <x-lareon::input.text name="{{$name}}[image]" :id="'dynamic_image-'.$randomItem"
                                        class="block w-full" :value="$value['image'] ?? ''" dir="ltr"/>
              </div>
          </div>

          <div class="mt-3">
              <x-lareon::input.label :title="__('content')" :for="'dynamic_content-'.$randomItem"/>
              <x-lareon::input.textarea name="{{$name}}[content]" :id="'dynamic_content-'.$randomItem"
                                        class="block w-full">{{$value['content'] ?? ''}}</x-lareon::input.textarea>
          </div>

          <div class="grid gap-3 md:grid-cols-2 mt-3">
              <div>
                  <x-lareon::input.label :title="__('link title')" :for="'dynamic_link_title-'.$randomItem"/>
                  <x-lareon::input.text name="{{$name}}[link_title]" :id="'dynamic_link_title-'.$randomItem"
                                        class="block w-full" :value="$value['link_title'] ?? ''"/>
              </div>
              <div>
                  <x-lareon::input.label :title="__('link url')" :for="'dynamic_link_url-'.$randomItem"/>
                  <x-lareon::input.text name="{{$name}}[link_url]" :id="'dynamic_link_url-'.$randomItem"
                                        class="block w-full" :value="$value['link_url'] ?? ''" dir="ltr"/>
              </div>
          </div>
      </div>

        <fieldset class="fieldset mt-5">
            <legend class="legend">{{$title}}</legend>
                <div class="flex flex-col max-h-screen w-full" x-data="AlpineComponents.TableEditor()">
                    <div class="flex-grow overflow-auto">
                        <table class="relative w-full border">
                            <thead class="border border-zinc-300 ">
                            <tr>
                                <template x-for="(heading, headingIndex) in headings" :key="headingIndex">
                                    <th class="px-6 py-1">
                                        <button type="button" role="button" x-on:click="removeColumn(headingIndex)"
                                                class="font-semibold uppercase text-sm bg-white rounded shadow p-1"
                                                x-show="headingIndex > 0 && headings.length > 2">
                                            -
                                        </button>
                                    </th>
                                </template>
                            </tr>
                            <tr>
                                <template x-for="(heading, headingIndex) in headings" :key="headingIndex">
                                    <th class="top-0 px-6 py-1">
                                        <x-lareon::input.text type="text" x-model="headings[headingIndex]" class="w-full !p-1"
                                                            x-bind:name="`{{$name}}[items][titles][]`"/>
                                    </th>
                                </template>
                                <th class="px-6 py-3" rowspan="1">
                                    <button type="button" role="button" x-on:click="addColumn"
                                            class="font-semibold uppercase text-sm bg-white rounded shadow p-1">
                                        +
                                    </button>
                                </th>
                            </tr>
                            </thead>
                            <tbody class="divide-y ">
                            <template x-for="(row, rowIndex) in rows" :key="rowIndex">
                                <tr>
                                    <template x-for="(column, columnIndex) in row" :key="columnIndex">
                                        <td class="px-6 py-4 text-center">
                                            <x-lareon::input.textarea type="text"
                                                                    x-bind:name="`{{$name}}[items][options][${rowIndex}][]`"
                                                                    class="w-full !p-1"
                                                                    x-model="rows[rowIndex][columnIndex]"
                                            ></x-lareon::input.textarea>
                                        </td>
                                    </template>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex flex-col gap-1">
                                            <button type="button" role="button"
                                                    class="font-semibold uppercase text-sm bg-white rounded shadow p-1"
                                                    x-on:click="removeRow(rowIndex)">
                                                -
                                            </button>

                                            <button type="button" role="button"
                                                    class="font-semibold uppercase text-sm bg-white rounded shadow p-1"
                                                    x-on:click="addNextRaw(rowIndex)">
                                                +
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>

                            <tr x-cloak>
                                <td class="px-6 py-4 text-center" :colspan="headings.length + 1">
                                    <button x-on:click="addRow" type="button" role="button"
                                            class="font-semibold uppercase text-sm bg-white rounded shadow p-1" >
                                        +
                                    </button>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
        </fieldset>
    </section>
</x-lareon::accordion.box>


@push('footerScripts')
    <script>
        window.AlpineComponents = {}

        window.AlpineComponents.TableEditor = function () {
            return {
                defaultColumnText: '',
                defaultCellText: '',
                headings: [{!! $headings !!}],
                rows: [
                        @foreach($items as $item)
                    [{!! "'".implode(" ',' ",$item)."'"!!}],
                    @endforeach
                ],

                addColumn() {
                    this.headings.push(this.defaultColumnText)

                    this.rows.forEach(row => {
                        row.push(this.defaultCellText)
                    })
                },
                removeColumn(index) {
                    this.headings.splice(index, 1)
                    this.rows.forEach(row => {
                        row.splice(index, 1)
                    })
                },
                addRow() {
                    const row = []
                    for (let i = 0; i < this.headings.length; i++) {
                        if (i === 0) {
                            row.push(this.rows.length + 1)
                        } else {
                            row.push(this.defaultCellText)
                        }
                    }
                    this.rows.push(row)
                },

                addNextRaw(index) {
                    console.log(index)
                    const row = []
                    for (let i = 0; i < this.headings.length; i++) {
                        if (i === 0) {
                            row.push(this.rows.length + 1)
                        } else {
                            row.push(this.defaultCellText)
                        }
                    }
                    this.rows = [
                        ...this.rows.slice(0, index + 1),
                        row,
                        ...this.rows.slice(index + 1)
                    ];
                },

                removeRow(index) {
                    this.rows.splice(index, 1)
                },

                useDefaultTemplate() {
                    this.$el.innerHTML = this.defaultTemplate
                },


            }
        }

    </script>
@endpush
