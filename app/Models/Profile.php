<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Profile extends Model
{
    protected $fillable = ['user_id', 'active_user_course_id', 'name'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function activeUserCourse(): BelongsTo
    {
        return $this->belongsTo(UserCourse::class, 'active_user_course_id');
    }
}
