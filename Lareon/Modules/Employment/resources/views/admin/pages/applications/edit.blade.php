<x-lareon::admin-editor-layout type="update"  :instance="$application">
    @section('title', __('visit the resume and info'))
    @section('description', $application->name))
    @section('formRoute', route('admin.employments.applications.update', $application))
    @section('header.start')
        <x-lareon::link.btn-outline :href="route('admin.employments.applications.index')" :title="__('all :title',['title'=>__('applications')])" color="index"/>
    @endsection
    @section('header.end')
        @parent
            <x-lareon::link.delete :href="route('admin.employments.applications.destroy', $application)" can="admin.vacancy.application.delete"/>
    @endsection
    @section('form')

        <table class="table-auto w-full">
            <tr>
                <th class="text-start p-3 border border-zinc-300">{{__('name')}}</th>
                <td class="text-start p-3 border border-zinc-300">{{$application->name}}</td>
            </tr>
            <tr>
                <th class="text-start p-3 border border-zinc-300">{{__('vacancy')}}</th>
                <td class="text-start p-3 border border-zinc-300">{{$application->vacancy_title}}</td>
            </tr>
            <tr>
                <th class="text-start p-3 border border-zinc-300">{{__('email')}}</th>
                <td class="text-start p-3 border border-zinc-300">{{$application->email}}</td>
            </tr>
            <tr>
                <th class="text-start p-3 border border-zinc-300">{{__('phone')}}</th>
                <td class="text-start p-3 border border-zinc-300">{{$application->phone}}</td>
            </tr>
            <tr>
                <th class="text-start p-3 border border-zinc-300">{{__('resume')}}</th>
                <td class="text-start p-3 border border-zinc-300 flex"><x-lareon::link.show :href="$application->showFile()"/></td>
            </tr>
            <tr>
                <th class="text-start p-3 border border-zinc-300">{{__('ip')}}</th>
                <td class="text-start p-3 border border-zinc-300">{{$application->ip_address}}</td>
            </tr>
            <tr>
                <th class="text-start p-3 border border-zinc-300">{{__('result')}}</th>
                <td class="text-start p-3 border border-zinc-300">
                    <span class="{{ match($application->result->value) {1 => 'badge-yellow',2 => 'badge-red',default => 'badge-green',} }}">
                        {{__($application->result->getName())}}
                    </span>
                </td>
            </tr>
        </table>
    @endsection
    @section('aside')
        <x-employment::sections.application-result :value="old('result'  , $application->result->value ?? 1)" />
        <x-lareon::sections.textarea :title="__('note')" name="note" :placeholder="__('write a :title' ,['title'=>__('note')])" :required="false" :open="false">{{old('note') ?? $application->note}}</x-lareon::sections.textarea>

    @endsection
</x-lareon::admin-editor-layout>
