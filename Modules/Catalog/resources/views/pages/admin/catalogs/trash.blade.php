<x-main::admin-trash-layout
    :indexRoute="route('admin.catalogs.index')"
    :restoreAllRoute="route('admin.catalogs.trash.restore')"
    :deleteAllRoute="route('admin.catalogs.trash.flush')"
    :instances="$catalogs"
    deleteRoute="admin.catalogs.trash.undo"
    restoreRoute="admin.catalogs.trash.prune"
    :title="__('catalogs')"
    :columns="['id'=>'#' ,'title'=>'title' , 'deleted at'=>'deleted_at','created at'=>'created_at']"
>
</x-main::admin-trash-layout>
