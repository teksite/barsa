<x-main::trash-layout :indexRoute="route('admin.comments.index')"
                      :restoreAllRoute="route('admin.comments.trash.restore')"
                      :deleteAllRoute="route('admin.comments.trash.flush')"
                      :instances="$comments"
                      deleteRoute="admin.comments.trash.undo"
                      restoreRoute="admin.comments.trash.prune"
                      :title="__('comments')" >

</x-main::trash-layout>
