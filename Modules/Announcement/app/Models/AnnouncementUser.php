<?php

namespace Modules\Announcement\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Announcement\Database\Factories\AnnouncementUserFactory;

class AnnouncementUser extends Model
{
    protected $table = 'announcement_user';

    protected $fillable = ['announcement_id', 'user_id', 'read_at',];


}
