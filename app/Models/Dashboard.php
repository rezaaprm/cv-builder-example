<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Dashboard extends Model
{
    //
    use SoftDeletes, HasFactory;

    //
    protected $table = 'tb_dashboard';
    protected $primaryKey = 'id_dashboard';

    //
    protected $keyType = 'int';
    public $incrementing = true;

    //
    protected $fillable = [
        'foto',
        'dashboard',
        'location',
        'phone',
        'email',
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
