<?php

namespace Modules\Employment\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Main\Casts\ImageCast;
use Modules\Main\Casts\JsonCast;
use Modules\Main\Enums\PublishStatusEnum;

class OccupationDemand extends Model
{
    protected $fillable = ['opportunity_id','name','email','phone','file','job_title','result','note','read_at','ip_address'];

    protected $casts = [
        'read_at'=>'timestamp'
    ];

    public function Opportunity()
    {
        return $this->belongsTo(OccupationOpportunity::class, 'opportunity_id');
    }
}
