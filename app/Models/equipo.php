<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    use HasFactory;
    protected $fillable = [
        'nombre',
        'entrenador',
        'estadio',
        'ciudad',
        'liga_id',
        'anio_fundacion'
    ];

    // funcion para relacionar el equipo con la liga a la que pertenece
    // quiero que en el index de equipos se muestre el nombre de la liga a la que pertenece cada equipo, para eso tengo que hacer una relacion entre las tablas de equipos y ligas, y para eso tengo que crear una funcion en el modelo de equipo que se llame liga y que me retorne la relacion entre las tablas de equipos y ligas, y luego en el controlador de equipos tengo que hacer un join entre las tablas de equipos y ligas para poder mostrar el nombre de la liga en el index de equipos

    public function liga()
    {
        return $this->belongsTo(Liga::class);
    }
}
