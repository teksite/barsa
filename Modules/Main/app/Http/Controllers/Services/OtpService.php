<?php

namespace Modules\Main\Http\Controllers\Services;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Mail;
use Modules\Main\Action\FetchServiceData;
use Modules\Main\Action\ServiceResult;
use Modules\Main\Action\ServiceWrapper;
use Modules\Main\Emails\OTP\SendOTPMail;
use Modules\Main\Models\OneTimePassword;
use Modules\Main\Traits\Trash\HasTrash;


class OtpService
{
    //use HasTrash;
    //const model = Module::class;

    public function sendOtp(User|Authenticatable $user, string $via, string $type, string $usage)
    {
        return app(ServiceWrapper::class)(function () use ($user, $usage, $type, $via) {


            $code = $user->oneTimePasswords()
                ->where('type', 'web')
                ->where('usage', 'login')
                ->whereBetween('expired_at', [Carbon::now(), Carbon::now()->addMinutes(15)])
                ->first();
            if (!$code) {
                $code = $user->oneTimePasswords()->create([
                    'type' => $type,
                    'usage' => $usage,
                    'expired_at' => Carbon::now()->addMinutes(15),
                    'code' => OneTimePassword::generateUniqueCode(),
                ]);
            }

            switch ($via) {
                case 'email':
                    $this->viaEmail($user, $code);
                    break;
                case 'sms':
                    $this->viaSMS();
                    break;
                case 'telegram':
                    $this->viaTelegram();
                    break;
            }
        });
    }

    public function validateOtp(User|Authenticatable $user, int|string $code, string $type, string $usage)
    {
        return app(ServiceWrapper::class)(function () use ($code, $user, $usage, $type) {


            $isCodeValid = $user->oneTimePasswords()
                ->where('type', 'web')
                ->where('usage', 'login')
                ->where('code', $code)
                ->whereBetween('expired_at', [Carbon::now(), Carbon::now()->addMinutes(15)])
                ->exists();
            return ['validation' => $isCodeValid];
        });
    }

    public function deleteTheOtp(User|Authenticatable $user, int|string $code)
    {
        return app(ServiceWrapper::class)(function () use ($user, $code) {
            return $user->oneTimePasswords()->where('code', $code)->delete();
        });
    }

    public function deleteOtps()
    {
        return app(ServiceWrapper::class)(function () {
            return OneTimePassword::query()->where('expired_at', '<', now())->delete();
        });
    }


    private function viaEmail(User $user, OneTimePassword $code)
    {
        Mail::to($user->email)->send(new SendOTPMail($code));
    }

    private function viaSMS()
    {

    }

    private function viaTelegram()
    {

    }

}
