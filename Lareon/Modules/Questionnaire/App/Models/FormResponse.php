<?php

namespace Lareon\Modules\Questionnaire\App\Models;

use Illuminate\Database\Eloquent\Model;

class FormResponse extends Model
{
    protected $table = 'questionnaire_form_responses';

    protected $fillable=['form_id','template'];

    public function form()
    {
        return $this->belongsTo(form::class);
    }
}
