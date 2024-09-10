<?php

namespace Modules\System\Http\Controllers\Web\Client\Solutions;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\View;
use Modules\System\Models\Solution;

class SolutionsController extends Controller
{

    public function show(Solution $solution)
    {
        $seo =$solution->generateSeo();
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

        return View::first(["pages.systems.solutions.templates.$solution->template", 'pages.systems.solutions.show'], compact('softwareGroup','solution','seo'));
    }


}
