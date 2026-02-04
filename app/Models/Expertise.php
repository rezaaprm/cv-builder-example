<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Expertise extends Model
{
    protected $table = 'tb_expertise';

    protected $primaryKey = 'id_expertise';
    protected $fillable = ['skill_name', 'level'];
}
