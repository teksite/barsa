<?php

namespace Lareon\CMS\App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Lareon\CMS\App\Cast\AvatarCast;
use Lareon\CMS\App\Traits\UserHasMeta;
use Lareon\CMS\Database\Factories\UserFactory;

use Lareon\Modules\Academy\App\Models\Course;
use Lareon\Modules\Academy\App\Models\CourseGroup;
use Lareon\Modules\Academy\App\Traits\HasCourse;
use Lareon\Modules\Seo\App\Traits\SeoAble;
use Teksite\Authorize\Traits\HasAuthorization;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable, HasAuthorization
        ,HasCourse
        /*, SeoAble ,UserHasMeta*/

        ;

    protected static function newFactory(): UserFactory|Factory
    {
        return UserFactory::new();
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = ['parent_id', 'name', 'email', 'phone', 'email_verified_at', 'phone_verified_at', 'password',
       'nick_name'
//          'username'
//        'slug', 'nick_name', 'telegram_id', 'featured_image',
    ];


    /**
     * @return string[]
     */
    static function rules(): array
    {
        return [
            'parent_id' => 'nullable|int',
            'name' => 'required|string|max:255',
//          'nick_name'=>'nullable|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:11',
//          'telegram_id'=>'nullable|string|max:255',
//          'featured_image'=>'nullable|string|max:255',
            'password' => 'required|string|min:8',
        ];
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'api_token',
//      'telegram_id',
        'parent_id',
        'id'
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'password' => 'hashed',
//            'featured_image' =>AvatarCast::class,
        ];
    }

    /**
     * @return bool
     */
    public function markPhoneAsVerified(): bool
    {
        return $this->forceFill([
            'phone_verified_at' => $this->freshTimestamp(),
        ])->save();
    }

    /**
     * @return BelongsTo|null
     */
    public function parent(): ?BelongsTo
    {
        return $this->parent_id ? $this->belongsTo(self::class, 'parent_id') : null;
    }



    /*
        public function path()
        {
            return Route::has('users.show') ?  route('users.show' , $this) : null;
        }
    */

    /*
        public function sitemapGroup(): string
        {
            return 'users';
        }
    */

    /*
        public function breadcrumb(): array
        {
            $breadcrumb = [];
            $breadcrumb[$this->attributes['name']] = $this->path();

            return $breadcrumb;
        }
        */
    public function courses()
    {
        return $this->belongsToMany(Course::class ,'academy_course_user');
    }
    public function relatedCourses()
    {
        return $this->belongsToMany(Course::class ,'academy_course_user');
    }
    public function hasCourse(Course $course): bool
    {
        return in_array($course->id, $this->courses->pluck('id')->toArray()) || $this->roleHasCourse($course) || $this->roleHasCourseGroup($course->group);
    }
    public function roleHasCourse(Course $course): bool
    {
        $res = false;
        foreach ($this->roles as $role) {
            $res = in_array($course->id, $role->courses->pluck('id')->toArray());
            if ($res) break;
        }
        return $res;
    }
    public function roleHasCourseGroup(CourseGroup $group): bool
    {
        $res = false;
        foreach ($this->roles as $role) {
            $res = in_array($group->id, $role->courseGroups->pluck('id')->toArray());
            if ($res) break;
        }
        return $res;
    }


}
