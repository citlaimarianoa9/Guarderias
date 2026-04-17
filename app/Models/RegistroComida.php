<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistroComida extends Model
{
    protected $table = 'registro_comidas';
    protected $primaryKey = 'id_registrocomida';
    
    // ESTA ES LA LÍNEA QUE FALTA:
    public $timestamps = false;

    // Esto permite que el parche del ID manual funcione
    public $incrementing = false; 

    protected $fillable = [
        'id_registrocomida', // Agrégalo aquí también por seguridad
        'id_ninio',
        'id_plato',
        'fecha',
        'cantidad'
    ];
}