<x-main::trash-layout :indexRoute="route('admin.articles.index')"
                      :restoreAllRoute="route('admin.articles.trash.restore')"
                      :deleteAllRoute="route('admin.articles.trash.flush')"
                      :instances="$articles"
                      deleteRoute="admin.articles.trash.undo"
                      restoreRoute="admin.articles.trash.prune"
                      :title="__('articles')"
>


</x-main::trash-layout>
