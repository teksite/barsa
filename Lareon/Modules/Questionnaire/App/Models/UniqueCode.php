<?php

namespace Lareon\Modules\Questionnaire\App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class UniqueCode extends Model
{
    protected $table = 'questionnaire_unique_codes';
    public $timestamps = false;
    protected $fillable =['codes' ,'used_at'];

    protected function casts(): array
    {
        return [
            'used_at' => 'timestamp',
        ];
    }
    protected static function booted()
    {
        parent::booted();
        static::addGlobalScope('unused', function (Builder $builder) {
            $builder->whereNull('used_at');
        });
    }

    public function markAsUsed(): bool
    {
        $this->used_at = now();
        return $this->save();
    }

    public function isUsed(): bool
    {
        return !is_null($this->used_at);
    }

    public function scopeUnused($query)
    {
        return $query->whereNull('used_at');
    }

    public function scopeUsed($query)
    {
        return $query->whereNotNull('used_at');
    }

}
