<x-main::admin-editor-layout :instance="$comment" method="PATCH">
    @section('title' , __('edit :title',['title'=>__('comment')]))))
    @section('header-description' , __("in this window you can edit the :title (:item)", ['title'=>__('comment') , 'item'=>$comment->title]))

    @section('formRoute',route('admin.comments.update', $comment))

    @section('hero-start-section')

        <x-main::link-header :title="__(':title list',['title' =>__('comments')])"
                             :href="route('admin.comments.index')"/>

    @can('comment-create')
            <x-main::link-header :title="__('reply to :title',['title'=>__('comment')])"  :href="route('admin.comments.show',$comment)"/>
        @endcan
    @endsection
    @section('hero-end-section')
        @can('comment-delete')
            <x-main::link-delete :route="route('admin.comments.destroy' , $comment)" title="{{$comment->name}}"/>
        @endcan
    @endsection

    @section('main')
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
                    <td class="p-3 flex items-center gap-3">
                        {{$comment?->user?->name ?? $comment->name}}
                        @if($comment->user_id)
                            @if(\Illuminate\Support\Facades\Route::has('users.show'))
                                <a href="{{$comment->user->path()}}" class="bg-blue-600 rounded-full p-0.5"
                                   target="_blank">
                                    <i class="tkicon tick fill-none stroke-white " size="14"></i>
                                </a>
                            @else
                                <i class="tkicon tick fill-none stroke-white bg-blue-600" size="14"></i>
                            @endif
                        @endif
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
                        <x-main::input-textarea name="message"
                                                class="block w-full">{{$comment->message}}</x-main::input-textarea>
                        <x-main::input-error :messages="$errors->get('message')" class="mt-2"/>

                    </td>
                </tr>
                <tr>
                    <th class="text-start p-3">
                        {{__('ip')}}
                    </th>
                    <td class="p-3">
                        {{$comment->ip_address}}

                    </td>
                </tr>

            </x-main::table>

        </x-main::box>
        @if($bloodline->count())
            <div>
                <h3>
                    {{__('comment line')}}
                </h3>
                <ul>
                    @foreach($bloodline as $cmnt)
                        <li class="p {{$cmnt->id ==$comment->id ? 'font-bold' :''}}">
                            <div class="flex items-center gap-3">
                           <span class="border border-slate-600 rounded-lg p-1">
                               {{$loop->index + 1}}
                           </span>
                                <p class="!mb-0">
                                    {{$cmnt->message}}
                                </p>
                                @if($cmnt->id !=$comment->id )

                                <span class="{{$cmnt->confirmed ? 'text-green-600' :'text-yellow-600'}} text-sm">
                                       {{$cmnt->confirmed ? __('confirmed') : __('pending')}}
                                </span>
                                <x-main::link-edit :route="route('admin.comments.edit',$cmnt)" title="{{$cmnt->title}}"/>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

    @endsection


    @section('aside')
        @include('comment::layouts.admin.sections.confirmation' ,['open'=>'true' ,'title'=>'confirmation','instance'=>$comment])
    @endsection


    @section('aside')

    @endsection

</x-main::admin-editor-layout>
