@php use Lareon\Modules\Questionnaire\App\Models\Form;use Lareon\Modules\Questionnaire\App\Models\Inbox; @endphp
    <x-lareon::box>
        <h3 class="text-center mb-3">
            {{__('forms')}}
        </h3>
        <table class="w-full text-center">
            <thead>
            <tr>
                <th>{{__('title')}}</th>
                <th>{{__('all')}}</th>
                <th>{{__('unread')}}</th>
            </tr>
            </thead>
            @foreach(Form::query()->whereHas('inbox')->select(['id','title'])->withCount([
            'inbox',
            'inbox as unread_count' => function ($query) {
            $query->whereNull('read_at');
                }
            ])->get() as $form )

                <tbody>
                <tr>
                    <td class="font-bold p-2 text-start">
                        <a class="regular"
                           href="{{route('admin.questionnaire.inboxes.index', ['form'=>$form])}}">{{$form->title}}</a>
                    </td>
                    <td class="p-2">{{$form->inbox_count}}</td>
                    <td class="font-bold p-2">{{$form->unread_count}}</td>
                </tr>
                </tbody>

            @endforeach
        </table>

        <div class="flex justify-between gap-6 mt-12">
            <strong>current year</strong>
            {{Inbox::query()
               ->whereIn('form_id', [9, 2, 7])
               ->where('created_at', '>', jdate()->getFirstDayOfYear()->toCarbon())
               ->count() }}
        </div>
        <div class="flex justify-between gap-6 mt-3">
            <strong>last year</strong>
            {{Inbox::query()
                           ->whereIn('form_id', [9, 2, 7])
                           ->where('created_at', '>', jdate()->getFirstDayOfYear()->subYears()->toCarbon())
                           ->where('created_at', '<', jdate()->getFirstDayOfYear()->toCarbon())
                           ->count() }}        </div>
        <div class="flex justify-between gap-6 mt-3 mb-3">
            <strong>total</strong>
            {{Inbox::query()->whereIn('form_id',[9,2,7])->count()}}
        </div>
        <p class="text-center">
            {{__('above data are collected from 22 ⁄ 9 ⁄ 2024')}}
            <br>
            (1403-07-01)
        </p>
    </x-lareon::box>
