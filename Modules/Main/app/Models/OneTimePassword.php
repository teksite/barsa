<?php

namespace Modules\Main\Models;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;


class OneTimePassword extends Model
{
    public $timestamps=false;

    protected $fillable = ['user_id', 'code', 'usage' ,'type', 'expired_at'];

    protected $casts = [
        //'code' => 'integer',
        //'expired_at'=>'timestamp'
    ];



    public function user()
    {
        return $this->belongsTo(User::class);
    }
    private function setExpiredTime()
    {
        return config('sitesetting.otp_expired_time');
    }


    public function generate(int|User $user, string $usage ,string $type)
    {
        if (is_integer($user)) $user=User::find($user);
        if($user) {
            $code = $this->generateCode();
            return $this->create([
                'user_id' => $user->id,
                'code' => $code,
                'usage' => $usage,
                'type' => $type,
                'expired_at' => Carbon::now()->addMinutes($this->setExpiredTime()),
            ]);
        }
        return null;
    }

    public function scopeGenerateCode(Builder $query,User|int $user, string $usage ,string $type)
    {
        return $this->generate($user,  $usage ,$type);
    }

    public function scopeGetUserCode(Builder $query,User|int $user, string $usage ,string $type)
    {
        if(is_integer($user)) $user=User::find($user);
        if($user){
            $raw = $query
                ->where('user_id', $user->id)
                ->where('usage', $usage)
                ->where('usage', $type)
                ->whereBetween('expired_at', [now(), now()->addMinutes($this->setExpiredTime())])
                ->firstOrFail();

            return [
                'code' => $raw->code,
                'expired_at' => $raw->expired_at,
                'usage'=> $raw->usage,
                'type'=> $raw->type,
            ];
        }
        return null;
    }

    public function scopeValidatingCode(Builder $query,User $user,int $code,string $usage ,string $type)
    {
        return !!$query
            ->where('user_id', $user->id)
            ->where('code', $code)
            ->where('usage', $usage)
            ->where('usage', $type)
            ->where('expired_at', '>=', now())
            ->where('expired_at', '<', now()->addMinutes($this->setExpiredTime()))
            ->first();
    }

    public function scopeDeleteUserCodes(Builder $query, int|User $user, $code)
    {
        $id=$user instanceof User ? $user->id : (integer)$user;
        return $query->where('user_id', $id)->where('code', $code)->delete();
    }

    public function scopeExpiredDeleteCodes(Builder $query)
    {
        return $query->where('expired_at', '<', now())->delete();
    }

    /**
     * @return int
     */
    public function generateCode(): int
    {
        do {
            $code = mt_rand(10000, 99999);
        } while ($this->FirstWhere('code', $code));
        return $code;
    }
    public function scopeGenerateUniqueCode(): int
    {
        return $this->generateCode();
    }

}
