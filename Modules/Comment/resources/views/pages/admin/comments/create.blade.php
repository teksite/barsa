<x-main::admin-editor-layout>
    @section('title' , __('new :title',['title'=>__('comment')]))))
    @section('formRoute',route('admin.comments.store'))
    @section('header-description' , __("in this window you create a new :title" , ["title"=>__('comment')]))


    @section('hero-start-section')
        <x-main::link-header :title="__(':title list',['title' =>__('comments')])" :href="route('admin.comments.index')"/>

    @can('comment-edit')
             <x-main::link-header :title="__('edit')"  :href="route('admin.comments.edit',$comment)"/>
        @endcan
    @endsection
    @section('hero-end-section') @endsection

    @section('main')
        @include('main::layouts.admin.sections.text' ,['open'=>'true' , 'name'=>'message','column'=>'message','title'=>'message',])
        <div class="hidden">
            <input type="hidden" name="model_type" value="{{$comment->model_type}}">
            <input type="hidden" name="model_id" value="{{$comment->model_id}}">
            <input type="hidden" name="parent_id" value="{{$comment->id}}">
        </div>
        <x-main::box>
            <x-main::table>
                <tr>
                    <th class="text-start p-3">
                        {{__('page')}}
                    </th>
                    <td class="p-3 flex items-center gap-6">
                        {{$comment->model->title}}
                        <a href="{{$comment->model->path()}}" target="_blank">
                            <i class="tkicon icon eye fill-none stroke-blue-600"></i>
                        </a>
                    </td>
                </tr>
                <tr>
                    <th class="text-start p-3">
                        {{__('author')}}
                    </th>
                    <td class="p-3">
                        {{$comment?->user?->name ?? $comment->name}}
                    </td>
                </tr>
                <tr>
                    <th class="text-start p-3">
                        {{__('email')}}
                    </th>
                    <td class="p-3">
                        {{$comment?->user?->email ?? $comment->email}}
                    </td>
                </tr>
                <tr>
                    <th class="text-start p-3">
                        {{__('message')}}
                    </th>
                    <td class="p-3">
                        {{$comment->message}}
                    </td>
                </tr>
                <tr>
                    <th class="text-start p-3">
                        {{__('created at')}}
                    </th>
                    <td class="p-3">
                        {{dateAdapter($comment->created_at)}}
                    </td>
                </tr>
            </x-main::table>
        </x-main::box>

    @endsection


    @section('aside')
        @include('comment::layouts.admin.sections.confirmation' ,['open'=>'true' ,'title'=>'confirmation'])

    @endsection

</x-main::admin-editor-layout>
