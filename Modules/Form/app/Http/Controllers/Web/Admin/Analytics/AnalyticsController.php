<?php

namespace Modules\Form\Http\Controllers\Web\Admin\Analytics;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Modules\Form\Models\Form;
use Modules\Form\Models\FormReceive;

class AnalyticsController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:form-receive-read'),
        ];
    }

    public function show(Request $request)
    {
        $forms = Form::all();
        $startDate = $request->get('fromDate') ? Carbon::create($request->get('fromDate')) : Carbon::now()->startOfMonth();
        $endDate = $request->get('toDate') ? Carbon::create($request->get('toDate')) : Carbon::now()->endOfMonth();
        $range = $request->get('range') ?? 'month';

        $dateRange = [];
        $currentDate = $startDate->copy();

        while ($currentDate->lte($endDate)) {
            $dateRange[] = $currentDate->format('Y-m-d');
            switch ($range) {
                case 'year':
                    $currentDate->addYear();
                    break;
                case 'week':
                    $currentDate->addWeek();
                    break;
                case 'day':
                    $currentDate->addDay();
                    break;
                case 'month':
                default:
                    $currentDate->addMonth();
            }
        }


        if (count($dateRange) == 1) {
            $dateRange[] = $endDate->format('Y-m-d');
        } elseif (count($dateRange) < 1) {
            $dateRange[] = $startDate->format('Y-m-d');
            $dateRange[] = $endDate->format('Y-m-d');
        }

        if (end($dateRange) != $endDate->format('Y-m-d')) {
            $dateRange[] = $endDate->format('Y-m-d');
        }

        $data = [];
        $j = 0;
        foreach ($forms as $form) {
            $data['dataset'][$j]['label'] = $form->title;
            for ($i = 0; $i < count($dateRange) - 1; $i++) {
                $data['dataset'][$j]['data'][] = $form->receives()->whereBetween('created_at', [$dateRange[$i], $dateRange[$i + 1]])->count();
            }
            $data['dataset'][$j]['borderWidth'] = 1;
            $j++;
        }

        $labelArray = [];
        for ($i = 0; $i < count($dateRange) - 1; $i++) {
            $labelArray[] = $dateRange[$i] . ' - ' . $dateRange[$i + 1];
        }
        $label = json_encode($labelArray);
        $dataSet = json_encode($data['dataset']);

        return view('form::pages.admin.analytics.show', compact('startDate', 'endDate', 'range', 'data', 'label', 'dataSet'));
    }
}
