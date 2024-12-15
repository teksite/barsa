<x-main::admin-trash-layout
    :indexRoute="route('admin.certificates.index')"
    :restoreAllRoute="route('admin.certificates.trash.restore')"
    :deleteAllRoute="route('admin.certificates.trash.flush')"
    :instances="$certificates"
    deleteRoute="admin.certificates.trash.undo"
    restoreRoute="admin.certificates.trash.prune"
    :title="__('certificates')"
    :columns="['id'=>'#' ,'title'=>'title' , 'deleted at'=>'deleted_at','created at'=>'created_at']"
>
</x-main::admin-trash-layout>
