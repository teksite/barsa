<?php

namespace Lareon\Modules\Theme\App\Http\Controllers\Api\Sources;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Lareon\Modules\Theme\App\Http\Controllers\Controller;
use Teksite\Handler\Actions\ServiceWrapper;
use Teksite\Lareon\Facade\JsonResponse;

class TinakFormController extends Controller
{
    public function send(Request $request)
    {

        $identifier=$request->input('identifier' , null);

        if ($request->ip() !== '185.73.226.41' || !Hash::check('tinaksoft.com',$identifier)){
            return response()->json([])->setStatusCode(404);
        }
        $info = [
            'pageType' => "تیناک" ?? "NOT MENTIONED",
            'event' => $request->input('fromWhere', "NOT MENTIONED"),
            'name' => $request->input('نام_و_نام_خانوادگی', "NOT MENTIONED"),
            'phone' => $request->input('شماره_تماس', "NOT MENTIONED"),
            'email' => $request->input('ایمیل', "NOT MENTIONED"),
            'software' => $request->input("محصولات_مورد_نظر_خود_را_انتخاب_کنید", "NOT MENTIONED"),
            'company' => $request->input('نام_شرکت', "NOT MENTIONED"),
            'activities' => $request->input('activities', "NOT MENTIONED"),
            'token' => '$2y$10$XHmdRIr94RHi0iTwKSQAf.Ih3DmjWZBnv98AI5tCMg82zZbk646bi',
            "createDate" => now()->format('Y-m-d H:i:s'),
        ];


      $result=  app(ServiceWrapper::class)(function () use ($info) {
            $url = 'https://my.barsasoft.com/api2/CRMRegistration/0.1/RegisterLead';

            $response = Http::withHeaders([
                'accept' => 'application/json',
            ])->post($url, $info);

            if (!in_array($response->status(), [200, 201])) {
                Log::error('HTTP Request Failed', [
                    'url' => $url,
                    'status' => $response->status(),
                    'response' => $response->body(),
                ]);
                return response()->json([])->setStatusCode($response->status());
            }
            return response()->json([])->setStatusCode(200);


        });

        return JsonResponse::response()->byResult($result)->reply();

    }
}
