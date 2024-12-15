<x-main::admin-trash-layout
    :indexRoute="route('admin.academy.episodes.index')"
    :restoreAllRoute="route('admin.academy.episodes.trash.restore')"
    :deleteAllRoute="route('admin.academy.episodes.trash.flush')"
    :instances="$episodes"
    deleteRoute="admin.academy.episodes.trash.undo"
    restoreRoute="admin.academy.episodes.trash.prune"
    :title="__('episodes')"
    :columns="['id'=>'#' ,'title'=>'title'  ,'course'=>'course->title' , 'deleted at'=>'deleted_at','created at'=>'created_at']"
>
</x-main::admin-trash-layout>
