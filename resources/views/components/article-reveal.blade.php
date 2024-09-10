@props(['instance'])
<article class="mb-12" x-data="{'open':false}">
    <h2>
        {{$instance->article->title}}
    </h2>
    <hr class="w-1/4 my-3">
    <div>
        <p>
            {!! $instance->article->excerpt !!}
        </p>
    </div>
    <div x-show="open" x-transition id="aria-article">
        {!! $instance->article->body !!}
    </div>
    <div class="text-center bg-gradient-to-t from-white to-white/50 pt-6 backdrop-blur-[1px]" :class="open ? '': '-mt-7'">
        <button type="button" role="button" x-on:click="open = ! open" aria-controls="aria-article"
                x-bind:aria-expanded="open"
                x-text="open ? '{{__('close this')}}' : '{{__('read rest of the article')}}'"
                class=" bg-gray-200 dark:text-gray-200 dark:bg-gray-800 px-3 py-1 rounded-lg transition-all duration-300 ease-linear shadow-none  hover:shadow-md hover:shadow-gray-400">
            {{__('read rest og the article')}}
        </button>
    </div>
</article>
