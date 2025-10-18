<?php

namespace Lareon\Modules\Employment\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Lareon\Modules\Employment\App\Enums\ApplicationStatusEnum;

class VacancyApplication extends Model
{
    use SoftDeletes;

    protected $fillable = ['vacancy_id','name','email','phone','file','vacancy_title','result','note','read_at','ip_address'];

    protected $casts = [
        'read_at'=>'timestamp',
        'result'=>ApplicationStatusEnum::class
    ];

    public function vacancy(): BelongsTo
    {
        return $this->belongsTo(Vacancy::class, 'vacancy_id');
    }
}
