<?php

namespace Lareon\Modules\System\App\Http\Controllers\Web\Client\Softwares;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Lareon\Modules\Seo\App\Logic\SeoGeneratorLogic;
use Lareon\Modules\System\App\Http\Controllers\Controller;
use Lareon\Modules\System\App\Models\Software;
use Lareon\Modules\System\App\Models\Solution;

class SoftwareController extends Controller
{
   public function __construct()
   {
   }

    public function index()
    {

   }

    public function show(Solution $solution ,Software $software)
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
        return View::first( ['pages.system.solutions.templates.' . $solution->template, 'pages.system.solutions.show'],
            compact('solution','softwareGroup' ,'seo')
        );
    }
}
