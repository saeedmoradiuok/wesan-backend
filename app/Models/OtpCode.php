<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OtpCode extends Model
{
    protected $fillable = ['mobile', 'code', 'expire_at', 'used_at'];

    protected function casts(): array
    {
        return [
            'expire_at' => 'datetime',
            'used_at' => 'datetime'
        ];
    }
}
