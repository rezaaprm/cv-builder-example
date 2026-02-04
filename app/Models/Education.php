<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Education extends Model
{
    //
    use SoftDeletes, HasFactory;

    //
    protected $table = 'tb_education';
    protected $primaryKey = 'id_education';

    //
    protected $keyType = 'int';
    public $incrementing = true;

    //
    protected $fillable = [
        'education',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    //
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];
}
