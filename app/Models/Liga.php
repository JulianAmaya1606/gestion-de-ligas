<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class liga extends Model
{
    use HasFactory;
    // protege la validacion de campos unicamente con los definidos en el formulario
    protected $fillable = [
        'nombre',
        'pais',
        'temporada',
        'descripcion',
        'estado'
    ];

    // funcion para relacionar la liga con los equipos que pertenecen a esa liga
    public function equipos()
    {
        return $this->hasMany(Equipo::class);
    }
}
