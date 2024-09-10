<x-main::panel-editor-layout>
    @section('title',__('comments'))
    @section('hero-start')
        <h2>
            {{__('edit :title' ,['title'=>__('comment')])}}
        </h2>
    @endsection
    @section('hero-end')

    @endsection

    @section('main')
        <x-main::box>
            <form action="{{route('panel.comments.update',$comment)}}" method="POST">
                @csrf
                @method('PATCH')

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
                            {{__('message')}}
                        </th>
                        <td class="p-3">
                            <x-main::input-textarea name="message"
                                                    class="block w-full">{{$comment->message}}</x-main::input-textarea>
                            <x-main::input-error :messages="$errors->get('message')" class="mt-2"/>

                        </td>
                    </tr>
                </x-main::table>

                <div class="mt-6 flex items-center justify-end">
                    <x-main::button-primary>
                        {{__('update')}}
                    </x-main::button-primary>
                </div>
            </form>
        </x-main::box>

    @endsection


    @section('aside')
        @include('comment::layouts.admin.sections.confirmation' ,['open'=>'true' ,'title'=>'confirmation','instance'=>$comment])
    @endsection


    @section('aside')

    @endsection

</x-main::panel-editor-layout>
