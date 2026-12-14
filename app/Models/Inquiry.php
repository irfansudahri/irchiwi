<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'email',
    'company',
    'service',
    'message',
    'ip_address',
    'status',
])]
class Inquiry extends Model
{
}
