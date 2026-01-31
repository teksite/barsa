@can('admin.questionnaire.form.read')
@php
    $forms = \Lareon\Modules\Questionnaire\App\Models\Form::whereHas('inbox')
        ->select(['id','title'])
        ->withCount([
            'inbox',
            'inbox as unread_count' => fn($query) => $query->whereNull('read_at')
        ])
        ->get();

    $formIds = [9,2,7];
    $firstDayCurrentYear = jdate()->getFirstDayOfYear()->getFirstDayOfYear()->toCarbon();
    $firstDayLastYear = jdate()->getFirstDayOfYear()->getFirstDayOfYear()->subYears()->toCarbon();

    $inboxes = \Lareon\Modules\Questionnaire\App\Models\Inbox::whereIn('form_id', $formIds);

    $totalCount = $inboxes->count();
    $currentYearCount = (clone $inboxes)->where('created_at', '>=', $firstDayCurrentYear)->count();
    $lastYearCount = (clone $inboxes)->where('created_at', '>=', $firstDayLastYear)
                                    ->where('created_at', '<', $firstDayCurrentYear)
                                    ->count();
@endphp

<x-lareon::box>
    <h3 class="text-center mb-3">{{ __('forms') }}</h3>
    <table class="w-full text-center">
        <thead>
        <tr>
            <th>{{ __('title') }}</th>
            <th>{{ __('all') }}</th>
            <th>{{ __('unread') }}</th>
        </tr>
        </thead>
        <tbody>
        @foreach($forms as $form)
            <tr>
                <td class="font-bold p-2 text-start">
                    <a class="regular" href="{{ route('admin.questionnaire.inboxes.index', ['form' => $form]) }}">
                        {{ $form->title }}
                    </a>
                </td>
                <td class="p-2">{{ $form->inbox_count }}</td>
                <td class="font-bold p-2">{{ $form->unread_count }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

   <div class="mt-6 px-3">
       <div class="flex justify-between gap-6 my-1">
           <strong>{{ __('current year') }}</strong>
           {{ $currentYearCount }}
       </div>
       <div class="flex justify-between gap-6 my-1">
           <strong>{{ __('last year') }}</strong>
           {{ $lastYearCount }}
       </div>
       <div class="flex justify-between gap-6 my-1">
           <strong>{{ __('total') }}</strong>
           {{ $totalCount }}
       </div>
   </div>

    <p class="text-center">
        {{ __('above data are collected :date', ['date' => dateAdapter('2024-09-22', 'Y-m-d')]) }}
    </p>
</x-lareon::box>
@endcan
