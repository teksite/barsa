@props(['benefit'])
<div class="w-full rounded-full relative bg-white dark:bg-slate-800 flex gap-3 items-center shadow-lg">
    <span class="border border-white bg-gray-200/75 rounded-full p-3">
        <i class="bg-primary-900 tkicon tick fill-none p-3 stroke-white flex justify-center items-center border border-primary-600 rounded-full" size="18" stroke-width="3"></i>
    </span>
    <span class="self-center w-full shadow-inner py-3 px-3 rounded-full">
       {{$benefit['title']}}
     </span>
</div>
