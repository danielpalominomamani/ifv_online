<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ErrorLog extends Model
{
    protected $table = 'ifv_error_log';

    protected $fillable = [
        'id_usuario',
        'level',
        'message',
        'stack_trace',
        'file',
        'line',
        'context'
    ];
}
