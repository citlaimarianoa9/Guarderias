<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Familiar extends Model
{
    protected $table = 'familiares'; // Asegúrate de que este sea el nombre en tu DB
    protected $primaryKey = 'id_fam';
    protected $fillable = [
        'id_persona',
        'DNI',
        'dir',
        'id_parentezco',
        'id_ninio'
    ];
    public $timestamps = false;
}