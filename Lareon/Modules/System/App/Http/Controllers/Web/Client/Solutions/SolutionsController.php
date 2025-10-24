<?php

namespace Lareon\Modules\System\App\Http\Controllers\Web\Client\Solutions;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Lareon\Modules\Seo\App\Logic\SeoGeneratorLogic;
use Lareon\Modules\System\App\Http\Controllers\Controller;
use Lareon\Modules\System\App\Models\Solution;

class SolutionsController extends Controller
{

    public function index()
    {
        $page=Solution::where('label','solution-index')->first() ?? null;
        $seo = $page ? (new SeoGeneratorLogic())->generate($page)->result : null;
        $solutions = Solution::query()->get();

        return view('pages.system.platform.index',compact('seo' ,'solutions' ,'page'));
    }

    public function show(Solution $solution)
    {
        $seo =  (new SeoGeneratorLogic())->generate($solution)->result;

        $softwareList=$solution->software;
        $softwareGroup=[];
        foreach ($softwareList as $software) {

            if($software->group_id){
                $softwareGroup[$software->group->title]['software'][]=$software;
                $softwareGroup[$software->group->title]['description']=$software->group->body;
            }else{
                $softwareGroup['softwares']['software'][]=$software;
            }
        }


        return View::first( ['pages.system.solutions.templates' . $solution->template, 'pages.system.solutions.show'],
            compact('solution','softwareGroup' ,'seo')
        );
    }
}
