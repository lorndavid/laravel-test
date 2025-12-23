<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    protected $fillable = ['name','address', 'phone', 'amount_riel', 'amount_usd'];
}
