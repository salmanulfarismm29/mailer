<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HrMail extends Model
{
    protected $fillable = [
        'email',
        'subject',
        'body',
        'attachment',
        'status',
        'error_message',
    ];
}
