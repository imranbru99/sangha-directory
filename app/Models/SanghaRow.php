<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SanghaRow extends Model
{
    protected $table = 'sangha_rows';

    protected $fillable = ['center_name', 'tradition', 'teacher_name', 'phone_no', 'city_name', 'active', 'updated_on', 'note'];

    protected $casts = ['active' => 'boolean', 'updated_on' => 'date'];
}
