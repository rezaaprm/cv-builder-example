<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Practical extends Model
{
    //
    use SoftDeletes, HasFactory;

    //
    protected $table = 'tb_practical';
    protected $primaryKey = 'id_practical';

    //
    protected $keyType = 'int';
    public $incrementing = true;

    //
    protected $fillable = [
        'practical',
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
